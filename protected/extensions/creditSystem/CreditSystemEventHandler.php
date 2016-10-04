<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CreditSystemEventHandler
{
  public static function doRedirectAfterSuccessOrder(EventOrder $event)
  {
    $order = $event->getOrder();

    if( $order->payment->isCredit() )
    {
      $redirectUrl = Yii::app()->credit->createUrl($order->payment->getPaymentTypeName(), $order->id);

      echo CJSON::encode(array(
        'status' => 'ok',
        'redirect' => $redirectUrl,
      ));

      Yii::app()->end();
    }
  }
}