<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\core\module;

use argilla\core\module\interfaces\UseConsoleCommand;
use CFileHelper;
use CWebModule;
use Yii;

class Module extends CWebModule
{
  /**
   * @return array
   * @throws \CException
   */
  public function getParents()
  {
    $parents = array();
    if( $parent = $this->getParentModule() )
    {
      $parents = \CMap::mergeArray(array($parent->getName() => $parent), $parent->getParents($parent));
    }

    return array_reverse($parents);
  }

  public function registerConsoleCommand()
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
}