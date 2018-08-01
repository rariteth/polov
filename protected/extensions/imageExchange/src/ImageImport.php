<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\imageExchange;

use argilla\ext\catalogExchange\data\DataManager;
use argilla\ext\catalogExchange\data\IDataManager;
use argilla\ext\catalogExchange\HeaderFilter;
use argilla\ext\catalogExchange\writer\IActionManager;
use argilla\ext\catalogExchange\writer\ActionManager;
use argilla\ext\csv\CsvConfig;
use argilla\ext\csv\CsvStreamIterator;
use argilla\ext\imageExchange\handler\ImageHandlerConfig;
use argilla\ext\imageExchange\handler\ProductImageHandler;
use argilla\ext\reader\Bundle;
use argilla\ext\reader\IReader;
use argilla\ext\reader\CallableClass;
use argilla\ext\reader\ReaderWithBuffer;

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

    $iterator = $this->createIterator($csvConfig);

    $reader = new ReaderWithBuffer(100);
    $reader->setIterator($iterator);

    $actionManger = new ActionManager();
    $dataManager = new DataManager();
    $dataManager->addFilter(new HeaderFilter());

    $config = new ImageHandlerConfig();
    $config->setSrcImagePath();

    $handler = new ProductImageHandler();
    $handler->setImageHandlerConfig($config);

    $dataManager->addHandler($handler);
    $this->bind($actionManger, $dataManager, $reader);
    $reader->run();
  }

  protected function bind(IActionManager $writerManager, IDataManager $dataManager, IReader $reader)
  {
    $readerCallable = new CallableClass();
    $readerCallable->setCallable(
      function (Bundle $bundle) use ($dataManager, $writerManager) {
        $actions = $dataManager->createWriterActions($bundle);
        $writerManager->executeActions($actions);
      }
    );

    $reader->setOnReadCallback($readerCallable);
  }

  protected function createIterator($csvConfig)
  {
    try
    {
      $iterator = new CsvStreamIterator($csvConfig);
    }
    catch(\Exception $e)
    {
      throw $e;
    }
    return $iterator;
  }

}