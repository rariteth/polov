<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\retailCrm\components;

use argilla\ext\retailCrm\components\api\RetailCrmApiConfig;
use argilla\order\entity\Status;
use argilla\order\repository\OrderRepository;
use argilla\order\entity\Order;

use Yii, DaoOrder, Arr, DaoCommon;

Yii::import('frontend.extensions.exportOrders.data.OrderContainer');
Yii::import('frontend.share.components.dao.*');
Yii::import('frontend.share.exception.WarningException');

class RetailCrmOrderManager
{
  const ORDER_PREFIX = 'order-';

  /**
   * @var DaoOrder
   */
  protected $daoOrder;

  protected $statuses;

  protected $retailCrmStatuses;

  /** @var RetailCrmApiConfig */
  protected $config;

  public function __construct()
  {
    $this->daoOrder = new DaoOrder();
    $this->statuses = $this->daoOrder->getOrderStatuses([], false, 'sysname');
    $this->config = new RetailCrmApiConfig();
  }

  /**
   * @param array $data
   *
   * @throws \CDbException
   */
  public function setOrderData(array $data)
  {
    //Обратный звонок не обрабатываем
    if( Arr::get($data, 'orderMethod') == 'callback' )
      return;

    $repository = new OrderRepository();

    $orderService = new OrderWriter();
    if( $order = $repository->getOrderByRetailCrmId($data['id']) )
    {
      // Пока новый заказ будет создаватся так, пока не будет клонирования с внутренними объектами
      $newOrder = $repository->getOrderByRetailCrmId($data['id']);
      $orderService->update($newOrder, $data);
      // to-do: довести до ума статусы, есть еще метод устаноски статуса в OrderRepository, нужно оставить один метод
      $this->refreshOrderStatusId($newOrder, $data);
      $this->processPayment($order, $newOrder);
      $repository->updateOrder($newOrder);
    }
    else
    {
      $order = $orderService->create($data);
      $this->refreshOrderStatusId($order, $data);
      $repository->createOrder($order);
    }
  }

  /**
   * @param mixed $retailCrmStatuses
   */
  public function setRetailCrmStatuses($retailCrmStatuses)
  {
    $this->retailCrmStatuses = $retailCrmStatuses;
  }

  protected function refreshOrderStatusId(Order $order, $data)
  {
    $currentStatusData = Arr::get($this->retailCrmStatuses, $data['status']);

    $dao = new DaoCommon('{{retailcrm_status}}');
    if( $compliance = $dao->getOne(['code' => $currentStatusData['group']]) )
    {
      $order->getStatus()->setId($compliance['order_status_id']);
    }
  }

  /**
   * @param Order $order
   * @param Order $newOrder
   *
   * Статус заказа нахотится в группе Выполнен - производим списание средств с холд на выполнено
   * Статус заказа находится в группе Отменен - отменяем оплату
   */

  protected function processPayment(Order $order, Order $newOrder)
  {
    if( $order->getStatus()->getId() == $newOrder->getStatus()->getId() )
      return;

    if( $newOrder->getStatus()->getId() == Status::ORDER_STATUS_COMPLETE )
    {
      try
      {
        $paymentRequest = $newOrder->getPayment()->getPaymentRequest();
        $paymentRequest->captureHold();
      }
      catch(\Throwable $exception)
      {
        //Логировать
      }

    }
    else if( $newOrder->getStatus()->getId() == Status::ORDER_STATUS_CANCEL )
    {
      try
      {
        $paymentRequest = $newOrder->getPayment()->getPaymentRequest();
        $paymentRequest->refund();
      }
      catch(\Throwable $exception)
      {
        //Логировать
      }

    }
  }

}