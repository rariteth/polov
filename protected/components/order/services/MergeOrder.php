<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\services;

use argilla\order\repository\OrderRepository;
use argilla\order\domains\Order;
use Yii;
use EventManager, CEvent;

Yii::import('frontend.extensions.exportOrders.data.OrderContainer');
Yii::import('frontend.share.components.dao.*');

class MergeOrder
{
  /**
   * OrderRepository
   */
  private $repository;

  public function __construct()
  {
    $this->repository = new OrderRepository();
  }

  /**
   * @param Order $order
   *
   * @return int|null
   * @throws \CDbException
   */
  public function tryCreateNewOrder(Order $order)
  {
    if( $currentOrder = $this->findOrder($order) )
      return null;

     $createdOrder = $this->repository->createOrder($order);
     return $createdOrder->getId();
  }

  public function mergeWithAllReplace(Order $order)
  {
    $currentOrder = $this->findOrder($order);

    $order->setId($currentOrder->getId());
    $currentStatus = $currentOrder->getStatus();
    $order->setStatus($currentStatus);
    $order->calcSum();

    $this->repository->updateOrder($order);
    $newOrder = $this->repository->getOrderById($order->getId());
    Yii::app()->eventManager->trigger(EventManager::ORDER_AFTER_UPDATE, new CEvent(null, ['order' => $newOrder, 'oldOrder' => $currentOrder]));
  }

  /**
   * @param Order $order
   *
   * @return Order|null
   */
  private function findOrder(Order $order)
  {
    //Получаеи заказ по GUID
    if( !($currentOrder = $this->getCurrentOrder($order->getExternalId())) )
    {
      //Получаеи заказ по number
      if( !($currentOrder = $this->getCurrentOrder($order->getCustomField('number'))) )
        return null;
    }

    return $currentOrder;
  }


  /**
   * @param $externalId
   *
   * @return Order
   */
  private function getCurrentOrder($externalId)
  {
    return $this->repository->getOrderByExternalId($externalId);
  }
}