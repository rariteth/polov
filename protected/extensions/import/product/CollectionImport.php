<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange;

use argilla\ext\catalogExchange\data\DataManager;
use argilla\ext\catalogExchange\handler\CollectionHandler;
use argilla\ext\catalogExchange\data\IDataManager;
use argilla\ext\command\CommandManager;
use argilla\ext\csv\CsvConfig;
use argilla\ext\csv\CsvStreamIterator;
use argilla\ext\reader\Bundle;
use argilla\ext\reader\IReader;
use argilla\ext\reader\CallableClass;
use argilla\ext\reader\ReaderWithBuffer;

class CollectionImport
{
  /**
   * @throws \Exception
   */
  public function run()
  {
    $this->readFile(\GlobalConfig::instance()->rootPath.'/f/exchange_1c/catalog/import_collections/category.csv');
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

    $reader = new ReaderWithBuffer(500);
    $reader->setIterator($iterator);

    $dataManager = new DataManager();
    $dataManager->addFilter(new HeaderFilter());
    $dataManager->addHandler(new CollectionHandler());
    $this->bind($dataManager, $reader);
    $reader->run();
  }

  protected function bind(IDataManager $dataManager, IReader $reader)
  {
    $readerCallable = new CallableClass();
    $readerCallable->setCallable(
      function (Bundle $bundle) use ($dataManager) {
        $commandManager = new CommandManager();
        $commandList = $dataManager->createCommandList($bundle);
        $commandManager->setCommandList($commandList);
        $commandManager->run();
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