<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.promoCode.*');

class PromoCodeController extends FController
{
  public function filter()
  {
    return array('ajaxOnly + ajax, completeCode');
  }

  public function actionApply()
  {
    $promoCode = trim(Yii::app()->request->getPost('promoCode'));
    $errorMessage = Yii::app()->promo->checkCodeAndGetMessage($promoCode);

    echo CJSON::encode(array(
      'error' => $errorMessage
    ));
  }
}