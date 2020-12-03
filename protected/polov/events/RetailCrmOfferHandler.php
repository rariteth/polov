<?php
namespace site\polov\events;

use Arr;
use League\Event\AbstractListener;
use League\Event\EventInterface;

class RetailCrmOfferHandler extends AbstractListener
{
  public function handle(EventInterface $event, \ArrayObject $retailOffer = null, $product = null, $offer = null)
  {
    if( $minOrderCount = Arr::get($product, 'min_order_count') )
    {
      $retailOffer['params']['min_order_count'] = [
        'code' => 'min_order_count',
        'name' => 'Мин. кол-во для заказа',
        'value' => $minOrderCount
      ];
    }

    if( $valueInPack = floatval(Arr::get($product, 'value_in_pack')) )
    {
      if( $valueInPack > 0 )
      {
        $retailOffer['params']['value_in_pack'] = [
          'code' => 'value_in_pack',
          'name' => 'Кол-во единиц',
          'value' => $valueInPack
        ];
      }
    }
  }

}