<?php

namespace argilla\modules\promoCode\controllers;

use CJSON;
use FController;
use Yii;

class PromoCodeController extends FController
{
  public function filter()
  {
    return array('ajaxOnly + ajax, completeCode');
  }

  public function actionApply()
  {
    $promoCode = trim(Yii::app()->request->getPost('promoCode'));
    $action = trim(Yii::app()->request->getPost('action'));

    if( $action == 'submit' )
    {
      $errorMessage = Yii::app()->promo->checkCodeAndGetMessage($promoCode);
    }
    else
    {
      Yii::app()->promo->clearCode();
      $errorMessage = null;
    }

    echo CJSON::encode(array(
      'error' => $errorMessage
    ));
  }
}