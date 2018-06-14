<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\catalogExchange;

use argilla\ext\csv\CsvConfig;
use argilla\ext\csv\CsvStreamIterator;
use argilla\ext\reader\Bundle;
use argilla\ext\reader\IReader;
use argilla\ext\reader\CallableClass;
use argilla\ext\reader\ReaderWithBuffer;

class CatalogImport
{
  public function run()
  {
    $this->readFile(\GlobalConfig::instance()->rootPath.'/f/import/artikul.csv');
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

    $writer = new Writer();
    $this->createWriter();

    $dataManager = new DataManager();
    $this->bind($writer, $dataManager, $reader);
    $reader->run();
  }

  protected function bind(IWriter $writer, IDataManager $dataManager, IReader $reader)
  {
    $writer = $this->createWriter();

    $writerCallable = new CallableClass();
    $writerCallable->setCallable(
      function (Bundle $bundle) use ($writer) {
        $writer->writeData($bundle->getItems());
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
      'section_id' => 'partition_id',
      'type_id' => 'section_id',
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
