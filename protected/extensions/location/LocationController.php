<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\location;

use FController, Yii;

class LocationController extends FController
{
  public function actionConfirm()
  {
    Yii::app()->location->confirm();
    echo '{}';
  }

  public function actionSetByAddress()
  {
    $address = Yii::app()->request->getPost('address');
    Yii::app()->location->setLocationByAddress($address);
    Yii::app()->location->confirm();
  }

  public function actionSetById($id)
  {
    Yii::app()->location->setLocationById($id);
    Yii::app()->location->confirm();
    $this->redirect(Yii::app()->user->getReturnUrl('/'));
  }
}