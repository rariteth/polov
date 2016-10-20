<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.exportOrders.data.OrderContainer');
Yii::import('frontend.share.components.dao.*');

use argilla\ext\order\repository\OrderRepository;
use argilla\ext\order\domains\Order;
use argilla\ext\order\domains\Product;

class OrderWriter
{
  /**
   * @var DaoOrder
   */
  protected $daoOrder;

  protected $statuses;

  public function __construct()
  {
    $this->daoOrder = new DaoOrder();
    $this->statuses = $this->daoOrder->getOrderStatusesByAttributes([], false, 'sysname');
  }

  public function writeData(array $data)
  {
    $orderId = $this->getSiteOrderId($data);
    $repository = new OrderRepository();

    if( !($order = $repository->getOrderById(($orderId))) )
      throw new WarningException('Не удалось найти заказ с id = '.$data['id']);

    $this->refreshOrderItems($order, $data['elements']);
    $order->getStatus()->setId($this->statuses[$data['status_id']]['id']);
    $order->getStatus()->setStatusForUser(Arr::get($data, 'status_for_user', ''));
    $order->setSum($data['sum']);

    $oldOrder = $repository->getOrderById($orderId);
    $repository->updateOrder($order);
    $newOrder = $repository->getOrderById($orderId);
    Yii::app()->eventsManager->raiseEvent(ArgillaEvents::ORDER_UPDATE, new CEvent(null, ['order' => $newOrder, 'oldOrder' => $oldOrder]));
  }

  protected function getSiteOrderId($data)
  {
    if( !preg_match('/'.OrderContainer::ORDER_PREFIX.'(\d+)_(\d+)/', $data['id'], $matches) )
      throw new WarningException('Не изветный id = '.$data['id']);

    return $matches[1];
  }

  protected function refreshOrderItems(Order $order, $items)
  {
    $products = [];
    foreach($items as $item)
    {
      $product = new Product();
      $product->setName($item['name']);
      $product->setPrice($item['price']);
      $product->setCount($item['amount']);
      $product->setSum($item['sum']);

      list($productGuid, $offerGuid) = explode('#', $item['id']);
      if( !empty($productGuid) )
        $product->setProductGuid($productGuid);
      if( !empty($offerGuid) )
        $product->setOfferGuid($offerGuid);

      $products[] = $product;
    }

    $order->setProducts($products);
  }
}