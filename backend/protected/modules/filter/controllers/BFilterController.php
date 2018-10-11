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

  public $showInMenu = true;

  public function beforeAction($action)
  {
    if( empty(Yii::app()->params['apiMode']) )
      return parent::beforeAction($action);

    return true;
  }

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

  /**
   * @throws BTestRedirectException
   * @throws CException
   */
  public function actionRefreshAll()
  {
    Yii::app()->attachEventHandler('onEndRequest', function ($event) {
      ViewHelper::showFlash('Обновление фильтров началось и может занять несколько минут');
      Utils::finishRequest();
      Utils::longLife(30);
      Utils::useDummyLogger();
      $filterManager = new BFilterManager();
      $filterManager->refreshFilterAssociation();
      $filterManager->refreshFilterTags();
    });

    if( empty(Yii::app()->params['apiMode']) )
    {
      $this->redirect('/backend/filter/filter');
    }
  }
}