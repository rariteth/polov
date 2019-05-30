<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\core\module;

use argilla\core\module\interfaces\UseConsoleCommand;
use Yii, CWebModule, FApplication;
Yii::import('frontend.components.FApplication');

class Module extends CWebModule
{
  public $frontendControllerMap = [];

  public $defaultController = null;

  protected function preinit()
  {
    if( Yii::app() instanceof FApplication )
      Yii::app()->controllerMap = array_merge(Yii::app()->controllerMap, $this->frontendControllerMap);
  }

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