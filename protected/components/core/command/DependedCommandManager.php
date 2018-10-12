<?php
namespace argilla\core\command;

/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class DependedCommandManager extends CommandManager
{
  protected function runCommands(&$commands)
  {
    array_map(function (ICommand $command){
      try
      {
        $command->execute();
        if( $command instanceof AbstractDependedCommand )
        {
          if( $dependedCommands = $command->getDependedCommands() )
          {
            $commandManager = new DependedCommandManager();
            $commandManager->setCommandList($command->getDependedCommands());
            $commandManager->run();
          }
        }
      }
      catch(\Exception $exception)
      {

      }
    }, $commands);
    $this->commands = [];
  }

}