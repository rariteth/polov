<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Пример подключения в backend.php
 * 'controllerMap' => [
 *  'processDispatcher' => 'argilla\\core\\process\\ProcessDispatcherController'
 * ],
 */
namespace argilla\core\process;

use argilla\core\process\component\ProcessDispatcher;
use BackendMenuInterface;
use BController, CAction;

class ProcessDispatcherController extends BController implements BackendMenuInterface
{
  public $name = 'Процессы';

  public $currentGroup = 'settings';

  /**
   * @throws \CHttpException
   */
  public function initMenu()
  {
    if( !\AccessHelper::checkAccessByClasses($this->getModule(), $this) )
      return;

    \Yii::app()->menu->getMenuBuilder()->addSecondLevelElement('settings', [
      'id' => 'processDispatcher',
      'label' => 'Процессы',
      'url' => '/backend/processDispatcher/view',
      'active' => false,
      'position' => 150,
      'icon' => ' fa-list-alt'
    ]);
  }

  public function actionIndex()
  {
    $dispatcher = new ProcessDispatcher();
    $processInfo = $dispatcher->getProcessInfo();

    echo json_encode($processInfo);
  }

  /**
   * @throws \Exception
   */
  public function actionView()
  {
    $dispatcher = new ProcessDispatcher();
    $processInfo = $dispatcher->getProcessInfo();

    $runningProcessList = [];
    $brakingProcessList = [];
    foreach($processInfo as $process)
    {
      if( $process->isRunning() )
      {
        $runningProcessList[] = $process;
      }
      else if( $process->isBraking() )
      {
        $brakingProcessList[] = $process;
      }
    }

    $this->render('frontend.components.core.process.view.view', [
      'runningProcessList' => $runningProcessList,
      'brakingProcessList' => $brakingProcessList
    ]);
  }

  public function checkAccess(CAction $action)
  {
    if( $action->getId() == 'index' )
      return;

    parent::checkAccess($action);
  }
}