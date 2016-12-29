<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.exportOrders.data.OrderContainer');
Yii::import('frontend.share.components.dao.*');

use argilla\order\repository\OrderRepository;
use argilla\order\domains\Order;
use argilla\order\domains\Product;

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

    $this->refreshOrderStatus($order, $data);
    $this->refreshOrderItems($order, $data['elements']);
    $order->setSum($data['sum']);

    $oldOrder = $repository->getOrderById($orderId);
    $repository->updateOrder($order);
    $newOrder = $repository->getOrderById($orderId);
    Yii::app()->eventManager->trigger(EventManager::ORDER_AFTER_UPDATE, new CEvent(null, ['order' => $newOrder, 'oldOrder' => $oldOrder]));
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
      if( !$order->isCanceled() && !empty($item['canceled']) )
        continue;

      $product = new Product();
      $product->setName($item['name']);
      $product->setPrice($item['price']);
      $product->setCount($item['amount']);
      $product->setSum($item['sum']);
      $product->setGuid($item['id']);

      $products[$item['id']] = $product;
    }

    $this->updateProducts($order, $products);
  }

  /**
   * @param Order $order
   * @param Product[] $products
   */
  protected function updateProducts(Order $order, $products)
  {
    $newProduct = [];

    foreach($order->getProducts() as $product)
    {
      if( isset($products[$product->getGuid()]) )
      {
        $product->setName($products[$product->getGuid()]->getName());
        $product->setPrice($products[$product->getGuid()]->getPrice());
        $product->setCount($products[$product->getGuid()]->getCount());
        $product->setSum($products[$product->getGuid()]->getSum());

        $newProduct[] = $product;

        unset($products[$product->getGuid()]);
      }
    }

    if( !empty($products) )
    {
      foreach($products as $product)
      {
        $newProduct[] = $product;
      }
    }

    $order->setProducts($newProduct);
  }

  protected function refreshOrderStatus(Order $order, $data)
  {
    if( Arr::get($data, 'status_for_user', '') == 'Отменен' )
      $order->cancel();
    else
      $order->getStatus()->setId($this->statuses[$data['status_id']]['id']);

    if( $data['delete'] == 'true' )
    {
      $order->delete();
      $order->cancel();
    }

    $order->getStatus()->setStatusForUser(Arr::get($data, 'status_for_user', ''));
  }
}