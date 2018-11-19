<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\core\module;

use argilla\core\module\interfaces\UseConsoleCommand;
use CWebModule;

class Module extends CWebModule
{
  private function registerConsoleCommand()
  {
    if( $this instanceof UseConsoleCommand && \Yii::app() instanceof \CConsoleApplication )
    {
      if( !($commands = $this->getConsoleCommandList()) )
        return;

      $app = \Yii::app();
      foreach($commands as $commandId => $command)
      {
        //to-do: Сделать проверку если консольная комманда есть, то добавить префикс
        if( isset($app->commandRunner->commands[$commandId]) )
          throw new \RuntimeException('Command '.$commandId.' already exists!');

        $app->commandRunner->commands[$commandId] = $command;
      }
    }
  }

  protected function preinit()
  {
    parent::init();

    $this->registerConsoleCommand();
  }
}