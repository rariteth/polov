<?php

namespace site\filters;

use OrderDeliveryType;
use Yii;

class OrderDeliveryTypeFilter implements \argilla\core\arr\ArrayFilterInterface
{
  public function filter(array &$array): void
  {
    $sumOrder = Yii::app()->controller->basket->getSumTotal();
    
    array_map(function ($element) use ($sumOrder) {

    }, $array);
  }
  
}