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
    if( !preg_match('/'.OrderContainer::ORDER_PREFIX.'(\d+)_(\d+)/', $data['id'], $matches) )
      throw new WarningException('Не изветный id = '.$data['id']);
    $orderId = $matches[1];

    $repository = new OrderRepository();

    if( !$repository->isSetOrder($orderId) )
      throw new WarningException('Не удалось найти заказ с id = '.$data['id']);

    $order = $repository->getOrderById($orderId);

/*
    $orderData = [
      'status_id' => $this->statuses[$data['status_id']]['id']
    ];
    Arr::insertIfExistsList($data, $orderData, [
      'sum',
      'status_for_user',
    ]);*/

    $order->getStatus()->setId($this->statuses[$data['status_id']]['id']);
    $order->getStatus()->setId($data['status_for_user']);
    $order->setSum($data['sum']);

    //удаление продуктов

    $repository->updateOrder($order);
    //$this->daoOrder->updateOrder($orderData, $orderId);
    //$this->writeOrderElements($orderId, $data['elements']);
  }

  protected function writeOrderElements($orderId, $orderElements)
  {
    $this->clearOldOrderElements($orderId);
    $this->addNewElements($orderId, $orderElements);
  }

  protected function clearOldOrderElements($orderId)
  {
    $orderProducts = $this->daoOrder->getOrderProductsByAttributes(['order_id' => $orderId], false, 'id');
    $this->daoOrder->deleteOrderProductsWithRelations(array_keys($orderProducts));
  }

  protected function addNewElements($orderId, $orderElements)
  {
    foreach($orderElements as $element)
    {
      list($productId, $offerId) = explode('#', $element['id']);

      $orderProductData = [
        'order_id' => $orderId,
        'name' => $element['name'],
        'price' => $element['price'],
        'count' => $element['amount'],
        'sum' => $element['sum']
      ];
      $orderProductId = $this->daoOrder->insertOrderProduct($orderProductData);

      $orderProductHistoryData = [
        'order_product_id' => $orderProductId,
        'type' => !empty($offerId) ? 'ProductOffer' : 'Product',
        'other_json' => CJSON::encode([
          'productSyncId' => $productId,
          'offerSyncId' => $offerId,
        ])
      ];

      $this->daoOrder->insertOrderProductHistory($orderProductHistoryData);
    }
  }
}