<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\core\command;

class CommandManager implements ICommandManager
{
  protected $commands = [];

  protected $positionCounter = 0;

  public function setCommandList(array $commandList)
  {
    foreach($commandList as $command)
    {
      $this->setCommand($command);
    }
  }

  public function setCommand(ICommand $command)
  {
    if( is_null($command->getPosition()) )
      $command->setPosition($this->positionCounter+=10);

    $this->commands[] = $command;
  }

  public function run()
  {
    $this->sortByPosition($this->commands);
    $this->runCommands($this->commands);
  }

  protected function sortByPosition(&$list)
  {
    uasort($list, function (ICommand $a, ICommand $b) {
      if( $a->getPosition() > $b->getPosition() )
        return 1;
      else if( $a->getPosition() < $b->getPosition() )
        return -1;
      else
        return 0;
    });
  }

  protected function runCommands(&$commands)
  {
    array_map(function (ICommand $command) {
      try
      {
        $command->execute();
      }
      catch(\Exception $exception)
      {

      }
    }, $commands);

    $this->commands = [];
  }
}