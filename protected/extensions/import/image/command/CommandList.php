<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\image\command;

use argilla\core\command\AbstractDependedCommand;
use argilla\core\command\CommandManager;
use argilla\core\command\ICommand;

class CommandList extends AbstractDependedCommand implements ICommand
{
  /**
   * @var CommandManager
   */
  private $commandManager;

  public function __construct(array $commandList)
  {
    $this->commandManager = new CommandManager();
    $this->commandManager->setCommandList($commandList);
  }

  public function execute()
  {
    $this->commandManager->run();
  }
}