<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\command;

abstract class AbstractDependedCommand extends AbstractCommand implements ICommand
{
  private $dependedCommand = [];

  public function addDependedCommand(ICommand $command)
  {
    $this->dependedCommand[] = $command;
  }

  /**
   * @return ICommand[]
   */
  public function getDependedCommands()
  {
    return $this->dependedCommand;
  }
}