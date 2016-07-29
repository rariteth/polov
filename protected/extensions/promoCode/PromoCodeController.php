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
    $promoCode = Yii::app()->request->getPost('promoCode');
    $errorMessage = $this->checkCodeAndGetMessage($promoCode);

    echo CJSON::encode(array(
      'error' => $errorMessage
    ));
  }

  protected function checkCodeAndGetMessage($promoCode)
  {
    Yii::app()->session->remove(PromoCodeWidget::PROMO_KEY);

    if( !$promoCode )
      return PromoCodeWidget::ERROR_EMPTY_CODE;

    if( !($promo = PromoCode::model()->findByAttributes(array('code' => $promoCode))) )
    {
      return PromoCodeWidget::ERROR_WRONG_CODE;
    }

    $this->applyPromoCode($promo);
    $errorMessage = null;
  }

  protected function applyPromoCode($model)
  {
    $data = array(
      'code' =>  $model->code,
      'discount' => $model->discount,
      'type' => isset($model->type_code) ? $model->type_code : ''
    );

    Yii::app()->session->add(PromoCodeWidget::PROMO_KEY, $data);
  }
}