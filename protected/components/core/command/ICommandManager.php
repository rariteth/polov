<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */


namespace argilla\core\command;


interface ICommandManager
{
  public function setCommand(ICommand $command);

  public function setCommandList(array $commandList);

  public function run();
}