<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\collectionImage;

use argilla\core\command\DependedCommandManager;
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

class ImageImport
{
  /**
   * @throws \Exception
   */
  public function run()
  {
    $this->readFile(\GlobalConfig::instance()->rootPath.'/f/exchange_1c/catalog/import_images/image.csv');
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

    $config = new ImageHandlerConfig();
    $config->setSrcImagePath();

    $handler = new ProductImageHandler();
    $handler->setImageHandlerConfig($config);

    $dataManager->addHandler($handler);
    $this->bind($dataManager, $reader);
    $reader->run();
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