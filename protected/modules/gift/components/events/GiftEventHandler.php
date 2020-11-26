<?php

namespace argilla\modules\gift\components\events;

use argilla\collection\components\CollectionManager;
use argilla\modules\gift\components\GiftManager;
use argilla\order\entity\Order;
use League\Event\EventInterface;

class GiftEventHandler extends \League\Event\AbstractListener
{
  public function handle(EventInterface $event, Order $order = null, CollectionManager $collectionManager = null)
  {
    $giftsDataProvider = GiftManager::getInstance()->getGiftsDataProviderByCollection($collectionManager);
    $order->setCustomField('giftsCount', $giftsDataProvider->totalItemCount);

    $basketFactory = new \argilla\order\factory\BasketOrderFactory();
    $products = array_map(function ($item) use($basketFactory) {
      return $basketFactory->createProduct($item);
    }, $giftsDataProvider->getData());

    $order->setCustomField('gifts', $products);
  }
}