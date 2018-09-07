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
use CController;

class ProcessDispatcherController extends CController
{
  public function actionIndex()
  {
    $dispatcher = new ProcessDispatcher();
    $processInfo = $dispatcher->getProcessInfo();

    echo json_encode($processInfo);
  }
}