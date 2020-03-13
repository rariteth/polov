<?php
namespace argilla\modules\import;

use argilla\core\command\CommandManager;

class DataWriter extends AbstractImportComponent
{
  public function getData(array $commandList)
  {

    $commandManager = new CommandManager();
    //$commandList = $dataManager->createCommandList($bundle);
    $commandManager->setCommandList($commandList);
    $commandManager->run();

    $this->mediator->sendData($this, []);
  }
}