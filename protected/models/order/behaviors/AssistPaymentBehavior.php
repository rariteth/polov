<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.order.behaviors
 */

Yii::import('frontend.models.order.payment.*');
Yii::import('frontend.models.order.paymentSystem.*');
Yii::import('frontend.models.order.paymentSystem.assist.*');

/**
 * Class AssistPaymentBehavior
 *
 * Поведение для работы с оплатами заказа через Ассист
 *
 * Example:
 *
 * return array(
 *   'paymentBehavior' => 'frontend.models.order.behaviors.AssistPaymentBehavior',
 * );
 *
 * @property OrderPayment $owner
 */
class AssistPaymentBehavior extends CModelBehavior
{
  /**
   * @return string
   */
  public function getSuccessUrl()
  {
    if($this->isRedirectPayment())
      return (new AssistSystem($this->owner->order_id))->renderWidget(true);
    elseif(isset(Yii::app()->controller))
      return Yii::app()->controller->createAbsoluteUrl('order/thirdStep');

    return null;
  }

  public function isRedirectPayment()
  {
    return in_array($this->owner->payment_type_id, [OrderPaymentType::E_PAY_CARD, OrderPaymentType::E_PAY]);
  }
}