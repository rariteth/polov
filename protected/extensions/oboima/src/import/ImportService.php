<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace oboima\import;

use argilla\core\command\CommandManager;
use argilla\core\command\DependedCommandManager;
use argilla\core\command\ICommandManager;
use argilla\core\csv\CsvConfig;
use argilla\core\csv\CsvStreamIterator;
use argilla\core\csv\OpenFileException;
use argilla\core\image\imageMaker\command\Copy;
use argilla\core\image\imageMaker\command\Fit;
use argilla\core\image\imageMaker\command\Resize;
use argilla\core\image\imageMaker\ImageManagerFactory;
use argilla\core\logger\DummyLogger;
use argilla\core\logger\ILogger;
use argilla\core\logger\Logger;
use argilla\core\process\Process;
use argilla\core\process\ProcessRunningAlreadyException;
use argilla\core\reader\Bundle;
use argilla\core\reader\CallableClass;
use argilla\core\reader\IReader;
use argilla\core\reader\ReaderWithBuffer;
use argilla\import\collection\handler\CollectionHandler;
use argilla\import\collectionImage\handler\CollectionImageHandler;
use argilla\import\component\data\DataManager;
use argilla\import\component\data\IDataManager;
use argilla\import\FileBackup;
use argilla\import\HeaderFilter;
use argilla\import\image\handler\ImageHandlerConfig;
use argilla\import\image\handler\ProductImageHandler;
use argilla\import\parameter\handler\ParameterHandler;
use argilla\import\parameter\JsonFileIterator;
use argilla\import\PrepareImport;
use argilla\import\product\handler\ProductHandler;
use argilla\import\product\handler\StructureHandler;
use argilla\import\twoWayAssociation\handler\TwoWayAssociationHandler;

class ImportService
{
  public $productCsvFilePath = '/f/exchange_1c/catalog/product/artikul.csv';
  
  public $productImageCsvFilePath = '/f/exchange_1c/catalog/product/images.csv';
  
  public $productParameterJsonPath = '/f/exchange_1c/catalog/product';
  
  public $productImageSourcePath = '/f/exchange_1c/catalog/product';
  
  public $productImageTargetPath = '/f/product';
  
  public $collectionCsvFilePath = '/f/exchange_1c/catalog/collection/category.csv';
  
  public $collectionImageCsvFilePath = '/f/exchange_1c/catalog/collection/images.csv';
  
  public $collectionImageSourcePath = '/f/exchange_1c/catalog/collection';
  
  public $collectionImageTargetPath = '/f/collection';
  
  public $backupDir = '/f/exchange_1c/backup';
  
  public $removeFilesAfterImport = false;
  
  private $prepare;
  
  /**
   * @var ILogger
   */
  private $logger;
  
  /**
   * @var Process
   */
  private $process;
  
  /**
   * @var FileBackup
   */
  private $backup;

  /**
   * ImportService constructor.
   * @throws \Exception
   */
  public function __construct()
  {
    $this->prepare = new PrepareImport();
    $this->logger = new DummyLogger();
    $this->backup = new FileBackup();
  }
  
  public function prepareImport()
  {
    $ditList = [
      dirname($this->productCsvFilePath),
      dirname($this->productImageCsvFilePath),
      $this->productParameterJsonPath,
      $this->productImageSourcePath,
      $this->productImageTargetPath,
      dirname($this->collectionCsvFilePath),
      dirname($this->collectionImageCsvFilePath),
      $this->collectionImageSourcePath,
      $this->collectionImageTargetPath,
      $this->backupDir
    ];
    
    $this->prepare->checkDirList($ditList);
    $this->backup->setBackupPath($this->createAbsolutePath($this->backupDir));
    $this->backup->setSubFolderTemplate();
  }
  
  /**
   * @throws \CException
   */
  public function importProduct()
  {
    $this->logger = new Logger('import_product.log');
    $this->logger->setDir('import');
    
    try
    {
      $this->process = Process::getInstance('ImportProduct');
      $this->process->setDescription('Импорт продуктов');
      $this->process->start('Импорт начат');
      $this->logger->log('Импорт начат');
      
      $filesList = [
        $this->createAbsolutePath($this->productCsvFilePath),
        $this->createAbsolutePath($this->productImageCsvFilePath),
      ];
      $filesList = array_merge($filesList, glob($this->createAbsolutePath($this->productParameterJsonPath.DIRECTORY_SEPARATOR.'*.json')));
      $this->backup->backupFileListToZip($this->backup->createBackupFilePath('product.zip'), $filesList);
      
      $needRefreshRelatedData = $this->importProductData();
      
      //$needRefreshRelatedData |= $this->importParameterWithAssociation();
      
      $this->importProductImage();
      
      if( $needRefreshRelatedData )
      {
        $this->calculateCurrency();
        $this->reindexFilter();
        $this->updateXML();
      }
      
      if( $this->removeFilesAfterImport )
      {
        $this->backup->removeFilesAndDirectories($this->createAbsolutePath($this->productImageSourcePath));
      }
      
      $this->process->finish('Импорт завершен');
      $this->logger->log('Импорт завершен');
    }
    catch(\Exception $exception)
    {
      $this->logger->error($exception->getMessage());
      throw $exception;
    }
  }
  
  /**
   * @throws \CException
   */
  public function importCollection()
  {
    $this->logger = new Logger('import_collection.log');
    $this->logger->setDir('import');
    $this->logger->log('Импорт начат');
    
    try
    {
      $this->process = Process::getInstance('ImportCollection');
      $this->process->setDescription('Импорт колекций');
      $this->process->start('Начат');

      
      $filesList = [
        $this->createAbsolutePath($this->collectionCsvFilePath),
        $this->createAbsolutePath($this->collectionImageCsvFilePath),
      ];
      $this->backup->backupFileListToZip($this->backup->createBackupFilePath('collection.zip'), $filesList);
      
      $needRefreshRelatedData = $this->importCollectionData();
      
      $this->importCollectionImage();
      
      if( $needRefreshRelatedData )
      {
        $command = new \oboima\command\CollectionCommand();
        
        $this->setTextStatus('Обновление сататуса наличия');
        $command->updateProductDump();
        
        $this->setTextStatus('Обновление опции скрытия цен');
        $command->updateProductHidePrice();
        
        $this->setTextStatus('Обновление опции видимости');
        $command->refreshAssignmentVisible();
        $command->updateProductVisible();
        
        $this->reindexFilter();
        $this->updateXML();
      }
      
      if( $this->removeFilesAfterImport )
      {
        $this->backup->removeFilesAndDirectories($this->createAbsolutePath($this->collectionImageSourcePath));
      }
      
      $this->process->finish('Импорт завершен');
      $this->logger->log('Импорт завершен');
    }
    catch(\Exception $exception)
    {
      $this->logger->error($exception->getMessage());
      throw $exception;
    }
  }
  
  /**
   * @throws \Exception
   */
  private function reindexFilter()
  {
    $this->setTextStatus('Переиндексация фильтра');
    
    $indexer = new \argilla\elasticSearch\ElasticSearchIndexer(1000);
    try
    {
      $indexer->reindexFilter();
    }
    catch(ProcessRunningAlreadyException $exception)
    {
      $this->logger->warning('В данный момент уже идет индека, индесация будет пропущена');
    }
  }
  
  /**
   * @throws \Exception
   */
  private function updateXML()
  {
    $this->setTextStatus('Обновление xml');

    $runner = new \CConsoleCommandRunner();
    $runner->commands = array(
      'XmlCommand' => array(
        'class' => 'frontend.commands.XmlCommand',
      ),
      'XmlSnippetCommand' => array(
        'class' => 'frontend.commands.XmlCommand',
      ),
    );
    
    $runner->run(array('yiic', 'XmlCommand', 'yandex'));
    //$runner->run(array('yiic', 'XmlSnippetCommand', 'yandexSnippet'));
  }
  
  private function calculateCurrency()
  {
    \Yii::import('frontend.share.currency.CurrencyManager');
    
    $message = 'Пересчет валюты в рубли';
    $this->process->setTextStatus($message);
    $this->logger->log($message);
    
    $currencyManager = new \CurrencyManager();
    $currencyManager->calculateProductsCurrency();
  }
  
  private function importProductData()
  {
    $this->setTextStatus('Импорт данных продуктов');
    $file = $this->createAbsolutePath($this->productCsvFilePath);
    
    $csvConfig = $this->createCsvConfig();
    $csvConfig->setFilePath($file);
    
    try
    {
      $iterator = new CsvStreamIterator($csvConfig);
    }
    catch(OpenFileException $exception)
    {
      $this->logger->warning('Отстутствуют данные о товарах, файл '.$exception->getFilePath());
      
      return false;
    }
    
    $reader = new ReaderWithBuffer(1000);
    $reader->setIterator($iterator);
    $dataManager = new DataManager();
    $dataManager->addFilter(new HeaderFilter());
    $dataManager->addHandler(new ProductHandler());
    $dataManager->addHandler(new StructureHandler());
    $this->bind($dataManager, $reader, new CommandManager());
    $reader->run();

    $this->setTextStatus('Импорт данных продуктов завершен');

    return true;
  }
  
  private function importParameterWithAssociation()
  {
    $this->setTextStatus('Импорт параметров и привязок');
    
    $jsonFileList = \ImportHelper::getFiles($this->createAbsolutePath($this->productParameterJsonPath), ['json'], 0);
    if( empty($jsonFileList) )
    {
      $this->logger->warning('Отстутствуют данные о параметрах и привязках');
      
      return false;
    }
    else
    {
      $this->process->setTextStatus('Импорт параметов и привязок');
      foreach($jsonFileList as $file)
      {
        $this->importParameterWithAssociationFromFile($file);
      }
    }
    
    return true;
  }
  
  /**
   * @throws \CException
   */
  private function importProductImage()
  {
    $this->setTextStatus('Импорт изображений');
    
    $file = $this->createAbsolutePath($this->productImageCsvFilePath);
    $imageHandlerConfig = $this->createProductImageHandlerConfig();
    
    $csvConfig = $this->createCsvConfig();
    $csvConfig->setFilePath($file);
    
    try
    {
      $iterator = new CsvStreamIterator($csvConfig);
    }
    catch(OpenFileException $exception)
    {
      $this->logger->warning('Отстутствуют данные о изображениях товаров, файл '.$exception->getFilePath());
      
      return;
    }
    
    $reader = new ReaderWithBuffer(100);
    $reader->setIterator($iterator);
    $dataManager = new DataManager();
    $dataManager->addFilter(new HeaderFilter());
    
    $handler = new ProductImageHandler();
    $handler->setImageHandlerConfig($imageHandlerConfig);
    $dataManager->addHandler($handler);
    $this->bind($dataManager, $reader, new DependedCommandManager());
    $reader->run();
  }
  
  /**
   * @return ImageHandlerConfig
   * @throws \CException
   */
  private function createProductImageHandlerConfig()
  {
    $config = new ImageHandlerConfig();
    $config->setSrcImagePath($this->createAbsolutePath($this->productImageSourcePath));
    $config->setOutImagePath($this->createAbsolutePath($this->productImageTargetPath));
    
    $imageManager = ImageManagerFactory::createImageManager();
    
    $copyTemplate = new Copy('', '');
    $config->addTemplateCommand($copyTemplate);
    
    $resizeTemplate = new Fit($imageManager);
    $resizeTemplate->setQuality(85);
    $resizeTemplate->setPrefix('pre_');
    $resizeTemplate->setWidth(294);
    $resizeTemplate->setHeight(365);
    $config->addTemplateCommand($resizeTemplate);
    
    $resizeTemplate = new Resize($imageManager);
    $resizeTemplate->setQuality(95);
    $resizeTemplate->setPrefix('big_');
    $resizeTemplate->setWidth(505);
    $resizeTemplate->setHeight(600);
    $config->addTemplateCommand($resizeTemplate);
    $logger = new Logger('import_product_image.log');
    $logger->setDir('import');
    $logger->showOnScreen(\Yii::app() instanceof \CConsoleApplication);
    $config->setLogger($logger);
    
    return $config;
  }
  
  /**
   * @param $file
   */
  private function importParameterWithAssociationFromFile($file)
  {
    $jsonIterator = new JsonFileIterator();
    $reader = new ReaderWithBuffer(200);
    $reader->setIterator($jsonIterator->createIterator($file));
    
    $dataManager = new DataManager();
    $dataManager->addHandler(new ParameterHandler());
    $dataManager->addHandler(new TwoWayAssociationHandler());
    $this->bind($dataManager, $reader, new CommandManager());
    $reader->run();
  }
  
  private function importCollectionData()
  {
    $this->setTextStatus('Импорт данных');
    $file = $this->createAbsolutePath($this->collectionCsvFilePath);
    $csvConfig = $this->createCsvConfig();
    $csvConfig->setFilePath($file);
    
    try
    {
      $iterator = new CsvStreamIterator($csvConfig);
    }
    catch(OpenFileException $exception)
    {
      $this->logger->warning('Отстутствуют данные о коллекциях, файл '.$exception->getFilePath());
      
      return false;
    }
    
    $reader = new ReaderWithBuffer(500);
    $reader->setIterator($iterator);
    $dataManager = new DataManager();
    $dataManager->addFilter(new HeaderFilter());
    $dataManager->addHandler(new CollectionHandler());
    $this->bind($dataManager, $reader, new CommandManager());
    $reader->run();
    
    return true;
  }
  
  /**
   * @throws \CException
   */
  private function importCollectionImage()
  {
    $this->setTextStatus('Импорт изображений');
    $file = $this->createAbsolutePath($this->collectionImageCsvFilePath);
    $imageHandlerConfig = $this->createCollectionImageHandlerConfig();
    
    $csvConfig = $this->createCsvConfig();
    $csvConfig->setFilePath($file);
    
    try
    {
      $iterator = new CsvStreamIterator($csvConfig);
    }
    catch(OpenFileException $exception)
    {
      $this->logger->warning('Отстутствуют данные о изображениях коллекций, файл '.$exception->getFilePath());
      
      return;
    }
    
    $reader = new ReaderWithBuffer(100);
    $reader->setIterator($iterator);
    $dataManager = new DataManager();
    $dataManager->addFilter(new HeaderFilter());
    
    $handler = new CollectionImageHandler();
    $handler->setImageHandlerConfig($imageHandlerConfig);
    $dataManager->addHandler($handler);
    $this->bind($dataManager, $reader, new DependedCommandManager());
    $reader->run();
  }
  
  private function setTextStatus($textStatus)
  {
    $this->process->setTextStatus($textStatus);
    $this->logger->log($textStatus);
    $this->logger->flush();
  }
  
  /**
   * @return ImageHandlerConfig
   * @throws \CException
   */
  private function createCollectionImageHandlerConfig()
  {
    $config = new ImageHandlerConfig();
    $config->setSrcImagePath($this->createAbsolutePath($this->collectionImageSourcePath));
    $config->setOutImagePath($this->createAbsolutePath($this->collectionImageTargetPath));
    
    $imageManager = ImageManagerFactory::createImageManager();
    
    $copyTemplate = new Copy('', '');
    $config->addTemplateCommand($copyTemplate);
    
    $resizeTemplate = new Fit($imageManager);
    $resizeTemplate->setQuality(97);
    $resizeTemplate->setPrefix('pre_');
    $resizeTemplate->setWidth(292);
    $resizeTemplate->setHeight(277);
    $config->addTemplateCommand($resizeTemplate);
    
    $resizeTemplate = new Resize($imageManager);
    $resizeTemplate->setQuality(97);
    $resizeTemplate->setPrefix('fit_');
    $resizeTemplate->setWidth(292);
    $resizeTemplate->setHeight(277);
    $config->addTemplateCommand($resizeTemplate);
    
    $logger = new Logger('import_collection_image.log');
    $logger->setDir('import');
    $logger->showOnScreen(\Yii::app() instanceof \CConsoleApplication);
    $config->setLogger($logger);
    
    return $config;
  }
  
  /**
   * @return CsvConfig
   */
  private function createCsvConfig()
  {
    $csvConfig = new CsvConfig();
    $csvConfig->setDelimiter(',');
    $csvConfig->setEnclosure('"');
    
    return $csvConfig;
  }
  
  private function bind(IDataManager $dataManager, IReader $reader, ICommandManager $commandManager)
  {
    $readerCallable = new CallableClass();
    $readerCallable->setCallable(
      function (Bundle $bundle) use ($dataManager, $commandManager) {
        $commandList = $dataManager->createCommandList($bundle);
        $commandManager->setCommandList($commandList);
        $commandManager->run();
      }
    );
    
    $reader->setOnReadCallback($readerCallable);
  }
  
  private function createAbsolutePath($path)
  {
    return \ImportHelper::createAbsolutePath($path);
  }
}