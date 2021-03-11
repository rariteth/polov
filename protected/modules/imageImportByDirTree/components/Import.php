<?php
namespace argilla\modules\imageImportByDirTree\components;

use argilla\core\command\DependedCommandManager;
use argilla\core\image\imageMaker\command\Copy;
use argilla\core\image\imageMaker\command\Fit;
use argilla\core\image\imageMaker\command\Resize;
use argilla\core\image\imageMaker\ImageManagerFactory;
use argilla\core\logger\Logger;
use argilla\core\reader\Bundle;
use argilla\core\reader\CallableClass;
use argilla\core\reader\IReader;
use argilla\core\reader\ReaderWithBuffer;
use argilla\import\component\data\DataManager;
use argilla\import\component\data\IDataManager;
use argilla\import\HeaderFilter;
use argilla\import\image\handler\ImageHandlerConfig;
use argilla\import\image\handler\ProductImageHandler;

class Import
{
  /**
   * @var ImportConfig
   */
  protected $config;

  /**
   * Import constructor.
   *
   * @param ImportConfig $config
   */
  public function __construct(ImportConfig $config = null)
  {
    if(!$config)
      $config = new ImportConfig();
    $this->config = $config;
  }

  public function run()
  {
    $iterator = $this->createDataIterator();

    $reader = new ReaderWithBuffer(100);
    $reader->setIterator($iterator);

    $dataManager = new DataManager();
    $imageHandlerConfig = $this->createImageHandlerConfig();

    $handler = new ProductImageHandler();
    $handler->setImageHandlerConfig($imageHandlerConfig);

    $dataManager->addHandler($handler);
    $this->bind($dataManager, $reader);
    $reader->run();
  }


  /**
   * @return ImageHandlerConfig
   * @throws \CException
   * @throws \CException
   */
  protected function createImageHandlerConfig()
  {
    $config = new ImageHandlerConfig();
    $config->setSrcImagePath($this->config->getPathForScan());
    //$config->setSrcImagePath(__DIR__.'/../../../../f/src');
    $config->setOutImagePath(__DIR__.'/../../../../f/product');

    $imageManager = ImageManagerFactory::createImageManager();

    \Yii::import('backend.modules.product.ProductModuleConfig');
    $productModuleConfig = \ProductModuleConfig::getInstance();

    $thumbnails = $productModuleConfig->getThumbnailsSettings();

    $copyTemplate = new Copy('', '');
    $config->addTemplateCommand($copyTemplate);

    foreach($thumbnails as $prefix => $thumbnail)
    {
      if( $prefix == 'origin' )
        continue;

      list($w, $h) = $thumbnail;

      $resizeTemplate = new Resize($imageManager);
      $resizeTemplate->setQuality(95);
      $resizeTemplate->setPrefix($prefix.'_');
      $resizeTemplate->setWidth($w);
      $resizeTemplate->setHeight($h);
      $config->addTemplateCommand($resizeTemplate);
    }

    $logger = new Logger('import_product_image.log');
    $logger->setDir('import');
    $logger->showOnScreen(\Yii::app() instanceof \CConsoleApplication);
    $config->setLogger($logger);

    return $config;
  }

  protected function bind(IDataManager $dataManager, IReader $reader)
  {
    $readerCallable = new CallableClass();
    $readerCallable->setCallable(
      function (Bundle $bundle) use ($dataManager) {
        $commandManager = new DependedCommandManager();
        $commandList = $dataManager->createCommandList($bundle);
        $commandManager->setCommandList($commandList);
        $commandManager->run();
      }
    );

    $reader->setOnReadCallback($readerCallable);
  }

  private function createDataIterator()
  {
    $iterator = new DirImageIterator();
    return $iterator->createJoinedList($this->config->getPathForScan(), $this->config->returnRelativeFilePath, ',');
  }
}