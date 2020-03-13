<?php
namespace argilla\modules\import;

use argilla\core\command\CommandManager;
use argilla\core\reader\Bundle;
use argilla\core\reader\CallableClass;
use argilla\core\reader\IReader;
use argilla\core\reader\ReaderWithBuffer;
use argilla\import\component\data\DataManager;
use argilla\import\component\data\IDataManager;
use argilla\import\product\handler\ProductHandler;
use argilla\import\product\handler\StructureHandler;

class ContentInteractor
{
  private $contendDataProvider;

  public function __construct(ContentDataProviderInterface $contentDataProvider)
  {
    $this->contendDataProvider = $contentDataProvider;
  }

  public function run()
  {
    $this->doIt();
  }

  protected function doIt()
  {

    //$reader = new Reader();
    $reader = new ReaderWithBuffer(500);
    $reader->setIterator($this->contendDataProvider->createIterator());

    $dataManager = new DataManager();
    $dataManager->addHandler(new ProductHandler());
    $dataManager->addHandler(new StructureHandler());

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

  private function loadProducts()
  {

  }
}