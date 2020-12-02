<?php

namespace argilla\modules\promoCode\components\events;

use argilla\modules\promoCode\components\DaoOrderPromoCode;
use argilla\order\entity\Order;

class RetailCrmMakeOrderHandler extends \League\Event\AbstractListener
{
  public function handle(\League\Event\EventInterface $event, \ArrayObject $retailCrmOrder = null, Order $order = null)
  {
    $daoOrderPromoCode = new DaoOrderPromoCode();
    if( $data = \Arr::reset($daoOrderPromoCode->getOrderPromoCodes(['order_id' => $order->getId()])) )
    {
      if(empty($data['promo_code']))
        return;

      $retailCrmOrder['customFields']['order_promo_code'] = $data['promo_code'];
    }
  }
}