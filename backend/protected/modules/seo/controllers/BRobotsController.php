<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BRobotsController extends BController
{
  public $position = 80;

  public $name = 'Robots.txt';

  public $moduleMenu = 'BRobots';

  public function actionIndex()
  {
    $model = new BRobots();

    if( Yii::app()->request->isPostRequest )
    {
      $data = Yii::app()->request->getParam('BRobots');

      if( !is_null($data) )
        $model->saveData($data);
    }

    $this->render('index', ['model' => $model, 'isAllowedEdit' => $model->isAllowedEdit()]);
  }
}