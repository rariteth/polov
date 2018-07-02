<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\parameterExchange;

use argilla\ext\catalogExchange\data\IDataManager;
use argilla\ext\parameterExchange\data\ParameterHandler;
use argilla\ext\reader\Bundle;
use argilla\ext\reader\CallableClass;
use argilla\ext\reader\IReader;
use argilla\ext\reader\ReaderWithBuffer;
use Yii, ImportHelper;

Yii::import('frontend.share.helpers.ImportHelper');

class ParameterImport
{
  public function run()
  {
    $files = $this->extractFiles();

    foreach($files as $file)
    {
      $this->importFile($file);
    }
  }

  private function extractFiles()
  {
    return ImportHelper::getFiles('f/import/parameters/temp', ['json']);
  }

  private function importFile($file)
  {
    $jsonIterator = new JsonFileIterator();
    $reader = new ReaderWithBuffer(100);
    $reader->setIterator($jsonIterator->createIterator($file));

    $dataManager = new \argilla\ext\catalogExchange\data\DataManager();
    $dataManager->addHandler(new ParameterHandler());

    $this->bind($reader, $dataManager);

    $reader->run();
  }

  private function bind(IReader $reader, IDataManager $dataManager)
  {
    $callable = new CallableClass();
    $callable->setCallable(function(Bundle $bundle) use ($dataManager) {
      $writerActions = $dataManager->createWriterActions($bundle);
      $e = $bundle->getItems();
    });
    $reader->setOnReadCallback($callable);
  }
}