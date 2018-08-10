<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\command;

class CommandManager implements IInvoker
{
  private $commands;

  public function setCommandList(array $commandList)
  {
    foreach($commandList as $command)
    {
      $this->setCommand($command);
    }
  }

  public function setCommand(ICommand $command)
  {
    $this->commands[] = $command;
  }

  private function sortByPosition()
  {
    uasort($this->commands, function (ICommand $a, ICommand $b){
      if( $a->getPosition() > $b->getPosition() )
        return 1;
      else if( $a->getPosition() < $b->getPosition() )
        return -1;
      else
        return 0;
    });
  }

  public function run()
  {
    $this->sortByPosition();

    array_map(function (ICommand $command){
      $command->execute();
    }, $this->commands);
  }
}