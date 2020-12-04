<?php

namespace argilla\modules\gift\components\events;

use argilla\modules\gift\models\Gift;
use argilla\order\entity\Order;
use argilla\order\entity\Product;
use League\Event\EventInterface;

class GiftOrderEventHandler extends \League\Event\AbstractListener
{
  public function handle(EventInterface $event, Order $order = null)
  {
    if( !($gifts =  $order->getCustomField('gifts')) )
      return;

    $products = $order->getProducts();
    /** @var Product $gift */
    foreach($gifts as $gift)
    {
      $gift->price = 0;
      $gift->discount = 0;
      $gift->discountPercent = 0;
      $gift->setType(Gift::class);
      $products[] = $gift;
    }

    $order->setProducts($products);
  }
}