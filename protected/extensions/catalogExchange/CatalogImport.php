<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\catalogExchange;

use argilla\ext\catalogExchange\data\DataManager;
use argilla\ext\catalogExchange\data\IDataManager;
use argilla\ext\catalogExchange\data\domain\ProductHandler;
use argilla\ext\catalogExchange\data\domain\StructureHandler;
use argilla\ext\catalogExchange\writer\IWriterManager;
use argilla\ext\catalogExchange\writer\WriterManager;
use argilla\ext\csv\CsvConfig;
use argilla\ext\csv\CsvStreamIterator;
use argilla\ext\reader\Bundle;
use argilla\ext\reader\IReader;
use argilla\ext\reader\CallableClass;
use argilla\ext\reader\ReaderWithBuffer;

class CatalogImport
{
  /**
   * @throws \Exception
   */
  public function run()
  {
    $this->readFile(\GlobalConfig::instance()->rootPath.'/f/exchange_1c/catalog/import_products/artikul.csv');
    //$this->readFile(\GlobalConfig::instance()->rootPath.'/f/import/simple.csv');
    //$this->readFile(\GlobalConfig::instance()->rootPath.'/f/import/category.csv');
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

    //$reader = new Reader();
    $reader = new ReaderWithBuffer(500);
    $reader->setIterator($iterator);

    $writerManger = new WriterManager();
    $dataManager = new DataManager();
    $dataManager->addFilter(new HeaderFilter());
    $dataManager->addHandler(new ProductHandler());
    $dataManager->addHandler(new StructureHandler());

    $this->bind($writerManger, $dataManager, $reader);
    $reader->run();
  }

  protected function bind(IWriterManager $writerManager, IDataManager $dataManager, IReader $reader)
  {
    $readerCallable = new CallableClass();
    $readerCallable->setCallable(
      function (Bundle $bundle) use ($dataManager, $writerManager) {
        $actions = $dataManager->createWriterActions($bundle);
        $writerManager->executeWriterActions($actions);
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
