<?php

namespace site\polov\events;

use argilla\order\entity\Order;
use argilla\order\entity\Product;
use League\Event\AbstractListener;

class RetailCrmOrderHandler extends AbstractListener
{
  public function handle(\League\Event\EventInterface $event, \ArrayObject $retailCrmOrder = null, Order $order = null)
  {
    array_map(function (Product $product) use($retailCrmOrder) {
      $data = [];

      if($val = $product->getProperty('value_in_pack'))
        $data['value_in_pack'] = $val;
      if($val = $product->getProperty('min_order_count'))
        $data['min_order_count'] = $val;

      if( empty($data) )
        return;

      $index = $this->findRetailOffer($retailCrmOrder, $product->getId());
      if( !is_null($index) )
      {
        $arrayObject = new \ArrayObject($retailCrmOrder['items'][$index]);
        RetailCrmFillParams::getInstance()->fill($arrayObject, $data, 'properties');
        $retailCrmOrder['items'][$index] = $arrayObject->getArrayCopy();
      }

    }, $order->getProducts());
  }

  protected function findRetailOffer($retailCrmOrder, $id)
  {
    foreach($retailCrmOrder['items'] as $index => $retailOffer)
    {
      if( $retailOffer['id'] == $id )
        return $index;
    }

    return null;
  }
}