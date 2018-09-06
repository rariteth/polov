<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\command;

class WatchProgressCommandManager implements ICommandManager
{
  protected $commandManager;

  protected $processManager;

  protected $commandCounter;

  public function __construct(ICommandManager $commandManager, \ProcessManager $processManager)
  {
    $this->commandManager = $commandManager;
    $this->processManager = $processManager;
  }

  public function setCommand(ICommand $command)
  {
    $this->commandManager->setCommand($command);
    $this->commandCounter++;
    $this->processManager->onStart($this->commandCounter);
  }

  public function setCommandList(array $commandList)
  {
    $this->commandManager->setCommandList($commandList);
    $this->commandCounter = count($commandList);
    $this->processManager->onStart($this->commandCounter);
  }

  public function run()
  {
    $this->commandManager->run();
    $this->processManager->onUpdate();
  }
}