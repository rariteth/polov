<?php

namespace site\filters;

use OrderDeliveryType;
use Yii;

class OrderDeliveryTypeFilter implements \argilla\core\arr\ArrayFilterInterface
{
  public function filter(array &$array): void
  {
    $array = array_filter($array, function (OrderDeliveryType $item) {
      if( Yii::app()->controller->basket->getSum() < 10000 )
      {
        return $item->id == OrderDeliveryType::SELF_DELIVERY;
      }
      else
      {
        return true;
      }
    });
  }

}