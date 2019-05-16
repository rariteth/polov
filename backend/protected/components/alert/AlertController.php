<?php
namespace backend\components\alert;

use Yii, BController;
use CAction, CHttpException;

class AlertController extends BController
{
  public function actionHide($id)
  {
    $repository = new AlertRepository();
    $repository->setInvisible($id);

    echo $repository->getCounter()->html();
  }

  protected function checkAccess(CAction $action)
  {
    if( Yii::app()->user->isGuest )
      throw new CHttpException(403, 'Доступ запрещен.');
  }
}