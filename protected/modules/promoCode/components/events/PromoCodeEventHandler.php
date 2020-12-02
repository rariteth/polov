<?php

namespace argilla\modules\promoCode\components\events;

use argilla\modules\promoCode\components\DaoOrderPromoCode;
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