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

  // TODO: Если этот контроллер будет подключен, то перенести сюда ProductController::actionRequestPromocode()


}