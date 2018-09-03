<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\parameter;

use argilla\import\component\data\IDataManager;
use argilla\core\command\CommandManager;
use argilla\import\parameter\handler\ParameterHandler;
use argilla\import\parameter\dto\JsonDto;
use argilla\core\reader\Bundle;
use argilla\core\reader\CallableClass;
use argilla\core\reader\IReader;
use argilla\core\reader\ReaderWithBuffer;
use Yii, ImportHelper;

Yii::import('frontend.share.helpers.ImportHelper');

class Import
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
    return ImportHelper::getFiles('f/exchange_1c/catalog/import_parameters/temp', ['json']);
  }

  private function importFile($file)
  {
    $jsonIterator = new JsonFileIterator();
    $reader = new ReaderWithBuffer(100);
    $reader->setIterator($jsonIterator->createIterator($file));

    $dataManager = new \argilla\import\component\data\DataManager();
    $dataManager->addHandler(new ParameterHandler());
    $this->bind($reader, $dataManager);

    $reader->run();
  }

  private function bind(IReader $reader, IDataManager $dataManager)
  {
    $callable = new CallableClass();
    $callable->setCallable(function(Bundle $bundle) use ($dataManager) {
      $commandManager = new CommandManager();
      $commandList = $dataManager->createCommandList($bundle);
      $commandManager->setCommandList($commandList);
      $commandManager->run();
    });
    $reader->setOnReadCallback($callable);
  }
}