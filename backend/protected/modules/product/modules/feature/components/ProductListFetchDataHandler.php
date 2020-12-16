<?php
namespace backend\modules\product\modules\feature\components;

use FActiveDataProvider;

class ProductListFetchDataHandler extends \League\Event\AbstractListener
{
  public function handle(\League\Event\EventInterface $event, FActiveDataProvider $dataProvider = null)
  {
    $featureService = new FeatureService();
    $featureService->setFeatureForDataProvider($dataProvider);
  }
}