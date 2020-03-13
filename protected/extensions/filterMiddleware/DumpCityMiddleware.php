<?php
namespace argilla\ext\filterMiddleware;

use argilla\filter\components\Filter;
use argilla\filter\components\interfaces\FilterMiddleWareInterface;
use Yii;

class DumpCityMiddleware implements FilterMiddleWareInterface
{
  public function run(Filter $filter)
  {
    $itemLabels = [];
    $itemLabels[Yii::app()->location->getCurrentLocation()->getId()] = 'Наличие в '.Yii::app()->location->getCurrentLocation()->getCity();
    //$itemLabels[-1] = 'Все магазины';
    //$itemLabels[0] = 'Нет в наличии';

    if( $dump = $filter->elements()->getByKey('dump_city', false) )
    {
      $dump->setItemLabels($itemLabels);
    }
  }
}