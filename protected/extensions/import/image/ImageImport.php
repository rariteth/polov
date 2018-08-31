<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\image;

use argilla\core\command\DependedCommandManager;
use argilla\core\logger\Logger;
use argilla\import\component\data\DataManager;
use argilla\import\component\data\IDataManager;
use argilla\import\HeaderFilter;
use argilla\core\csv\CsvConfig;
use argilla\core\csv\CsvStreamIterator;
use argilla\import\image\handler\ImageHandlerConfig;
use argilla\import\image\handler\ProductImageHandler;
use argilla\core\reader\Bundle;
use argilla\core\reader\IReader;
use argilla\core\reader\CallableClass;
use argilla\core\reader\ReaderWithBuffer;
use argilla\core\image\imageMaker\command\Copy;
use argilla\core\image\imageMaker\command\Fit;
use argilla\core\image\imageMaker\command\Resize;
use argilla\core\image\imageMaker\ImageManagerFactory;

class ImageImport
{

  /**
   * @throws \Exception
   */
  public function run()
  {
    $this->readFile(\GlobalConfig::instance()->rootPath.'/f/exchange_1c/catalog/import_images/images.csv');
    //$this->readFile(\GlobalConfig::instance()->rootPath.'/f/exchange_1c/catalog/import_images/images_products.csv');
  }

  /**
   * @param $filePath
   *
   * @throws \Exception
   */
  protected function readFile($filePath)
  {
    $csvConfig = new CsvConfig();
    $csvConfig->setDelimiter(',');
    $csvConfig->setFilePath($filePath);
    $csvConfig->setEnclosure('"');

    $iterator = new CsvStreamIterator($csvConfig);

    $reader = new ReaderWithBuffer(100);
    $reader->setIterator($iterator);

    $dataManager = new DataManager();
    $dataManager->addFilter(new HeaderFilter());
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
    $config->setSrcImagePath(__DIR__.'/../../../../f/src/images');
    $config->setOutImagePath(__DIR__.'/../../../../f/product');

    $imageManager = ImageManagerFactory::createImageManager();

    $copyTemplate = new Copy('', '');
    $config->addTemplateCommand($copyTemplate);

/*    $resizeTemplate = new Resize($imageManager);
    $resizeTemplate->setQuality(97);
    $resizeTemplate->setPrefix('pre_');
    $resizeTemplate->setWidth(294);
    $resizeTemplate->setHeight(640);
    $config->addTemplateCommand($resizeTemplate);*/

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
}