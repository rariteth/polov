<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BFilterController extends BController
{
  public $name = 'Фильтер';

  public $modelClass = 'BFilterModel';

  public $showInMenu = false;

  public function actionCreate()
  {
    $model = new $this->modelClass;
    $model->attributes = Yii::app()->request->getParam(get_class($model));
    $this->actionSave($model);
  }

  public function actionSave($model)
  {
    $this->saveModels(array($model));
  }
}