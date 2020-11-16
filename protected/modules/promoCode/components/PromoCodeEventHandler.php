<?php

namespace argilla\modules\promoCode\components;

/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\order\entity\Order;
use Yii;

Yii::import('frontend.extensions.promoCode.DaoOrderPromoCode');

class PromoCodeEventHandler extends \League\Event\AbstractListener
{
  /**
   * @param \League\Event\EventInterface $event
   * @param Order $param
   */
  public function handle(\League\Event\EventInterface $event, $param = null)
  {
    $orderId = $param->getId();
    $daoOrderPromoCode = new DaoOrderPromoCode();
    $code = Yii::app()->promo->getCode();
    Yii::app()->promo->applyCode();
    if( !empty($code))
    {
      $daoOrderPromoCode->insertOrderPromoCode(['order_id' => $orderId, 'promo_code' => $code]);
    }
  }
}