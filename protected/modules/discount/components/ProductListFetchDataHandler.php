<?php

namespace argilla\modules\discount\components;
use FActiveDataProvider;

class ProductListFetchDataHandler extends \League\Event\AbstractListener
{
  public function handle(\League\Event\EventInterface $event, FActiveDataProvider $dataProvider = null)
  {
    $discountService = new DiscountService();
    $discountService->setDiscountForDataProvider($dataProvider);
  }
}