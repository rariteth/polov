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
use argilla\ext\catalogExchange\data\ProductHandler;
use argilla\ext\catalogExchange\data\StructureHandler;
use argilla\ext\catalogExchange\writer\IWriterManager;
use argilla\ext\catalogExchange\writer\WriterManager;
use argilla\ext\csv\CsvConfig;
use argilla\ext\csv\CsvStreamIterator;
use argilla\ext\reader\Bundle;
use argilla\ext\reader\BundleList;
use argilla\ext\reader\IReader;
use argilla\ext\reader\CallableClass;
use argilla\ext\reader\ReaderWithBuffer;

class CatalogImport
{
  public function run()
  {
    $this->readFile(\GlobalConfig::instance()->rootPath.'/f/import/simple.csv');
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

    $iterator = $this->createIterator($csvConfig);

    //$reader = new Reader();
    $reader = new ReaderWithBuffer(100);
    $reader->setIterator($iterator);

    $writer = new WriterManager();
    $this->createWriter();

    $dataManager = new DataManager();
    $dataManager->addFilter(new HeaderFilter());
    $dataManager->addHandler(new ProductHandler());
    $dataManager->addHandler(new StructureHandler());

    $this->bind($writer, $dataManager, $reader);
    $reader->run();
  }

  protected function bind(IWriterManager $writer, IDataManager $dataManager, IReader $reader)
  {
    //$writer = $this->createWriter();

    $writerCallable = new CallableClass();
    $writerCallable->setCallable(
      function (Bundle $bundle) use ($writer) {
        $writer->write($bundle);
        //$writer->writeData($bundle->getItems());
        //$writer->write($bundle->getItems());
      }
    );

    $readerCallable = new CallableClass();
    $readerCallable->setCallable(
      function (Bundle $bundle) use ($dataManager, $writerCallable) {
        $preparedBundle = $dataManager->prepareItems($bundle);
        $writerCallable->call($preparedBundle);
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

  protected function createWriter()
  {
    \Yii::import('frontend.extensions.argillaImport.components.writer.config.ProductWriterConfig');
    $writerConfig = new \ProductWriterConfig();
    $writerConfig->setAssignmentStructure(array(
      'category_id' => 'category_id',
      'collection_id' => 'category_id',
    ));

    $writerConfig->setUniqueAttribute('sync_id');
    //$writerConfig->addAllowedUpdateAttribute('notice');

    $logManager = new \FileLogManager('import.log');
    $w = new \Writer($logManager);
    $w->setConfig($writerConfig);
    $w->init();

    return $w;
  }
}
