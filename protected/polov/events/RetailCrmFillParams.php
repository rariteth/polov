<?php
namespace site\polov\events;

use argilla\core\traits\Singleton;
use Arr;

/**
 * Class RetailCrmFillParams
 * @method static self getInstance()
 */
class RetailCrmFillParams
{
  use Singleton;

  public function fill(\ArrayObject $retailOffer, $product, $key = 'params')
  {
    if( $minOrderCount = floatval(Arr::get($product, 'min_order_count')) )
    {
      $retailOffer[$key]['min_order_count'] = [
        'code' => 'min_order_count',
        'name' => 'Мин. кол-во для заказа',
        'value' => $minOrderCount
      ];
    }

    if( $valueInPack = floatval(Arr::get($product, 'value_in_pack')) )
    {
      if( $valueInPack > 0 )
      {
        $retailOffer[$key]['value_in_pack'] = [
          'code' => 'value_in_pack',
          'name' => 'Кол-во единиц',
          'value' => $valueInPack
        ];
      }
    }
  }
}