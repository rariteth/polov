<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\writer;

use argilla\ext\catalogExchange\writer\actionScope\IActionScope;
use argilla\ext\catalogExchange\writer\actionScope\ActionScope;

class ActionManager implements IActionManager
{
  /**
   * @var IWriterAction[]
   */
  private $actionList;

  /**
   * @var \LogService
   */
  private $logger;

  public function __construct()
  {
    $this->actionList = [];

    \Yii::import('frontend.share.components.LogService');
    $this->logger = new \LogService('writer.log');
  }

  /**
   * @param IActionScope[] $actions
   */
  public function executeActions(array $actions)
  {
    foreach($actions as $action)
    {
      try
      {
        $this->execute($action);
      }
      catch(\Exception $exception)
      {
        $this->logger->error($exception->getMessage());
      }
    }
  }

  protected function execute(IActionScope $actionScope)
  {
    if( !($action = $this->getAction($actionScope->getActionClass())) )
      return;

    if( $actionScope->getActionType() == ActionScope::TYPE_UPDATE )
    {
      $action->update($actionScope);
    }
    else if( $actionScope->getActionType() == ActionScope::TYPE_INSERT )
    {
      $action->insert($actionScope);
    }
    else if( $actionScope->getActionType() == ActionScope::TYPE_DELETE )
    {
      $action->delete($actionScope);
    }
  }

  /**
   * @param $actionClass
   *
   * @return IWriterAction|null
   */
  private function getAction($actionClass)
  {
    if( !isset($this->actionList[$actionClass]) )
    {
      try
      {
        $writer = new $actionClass;
        $this->actionList[$actionClass] = $writer;
      }
      catch(\Exception $exception)
      {

      }
    }

    return $this->actionList[$actionClass];
  }
}