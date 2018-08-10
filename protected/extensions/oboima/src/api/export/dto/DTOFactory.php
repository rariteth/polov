<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\api\export\dto;

class DTOFactory
{
  /**
   * @param \argilla\order\domains\Order $order
   *
   * @return Order
   */
  public function createOrder(\argilla\order\domains\Order $order)
  {
    $dtoOrder = new Order();
    $dtoOrder->name = $order->getBuyer()->getName();
    $dtoOrder->phone = $order->getBuyer()->getPhone();
    $dtoOrder->email = $order->getBuyer()->getEmail();
    $dtoOrder->client_ip = $order->getBuyer()->getIp();

    $dtoOrder->region = '';
    $dtoOrder->ip_region = '';
    $dtoOrder->city = '';
    $dtoOrder->comments = $order->getComment();

    $dtoOrder->items = $this->getOrderItems($order->getProducts());
    $dtoOrder->total = $order->getTotalSum();

    $dtoOrder->delivery = '';
    $dtoOrder->delivery_code = '';
    $dtoOrder->manager_id = '';

    $dtoOrder->invite_code = '';
    $dtoOrder->customer_guid = '';

    return $dtoOrder;
  }

  /**
   * @param \argilla\order\interfaces\IProduct[] $products
   *
   * @return Item[]
   */
  private function getOrderItems($products)
  {
    $items = [];
    foreach($products as $product)
    {
      $items[] = $this->createOrderItem($product);
    }

    return $items;
  }

  /**
   * @param \argilla\order\interfaces\IProduct $product
   *
   * @return Item
   */
  private function createOrderItem(\argilla\order\interfaces\IProduct $product)
  {
    $orderItem = new Item();
    $orderItem->sku = $product->getGuid();
    $orderItem->count = $product->getCount();
    $orderItem->price = $product->getPrice();
    $orderItem->cost = $product->getSum();
    if( $comment = $product->items()->getItemByType('comment') )
      $orderItem->comment = $comment->getValue();

    $orderItem->discount = '';
    $orderItem->provider_guid = '';

    return $orderItem;
  }
}