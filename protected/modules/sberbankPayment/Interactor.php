<?php

namespace argilla\modules\sberbankPayment;

use argilla\ext\retailCrm\components\api\RetailCrmApi;
use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;
use argilla\modules\paymentSystem\abstracts\order\PaymentStatusInterface;
use argilla\modules\sberbankPayment\components\api\OrderInfo;
use argilla\modules\sberbankPayment\components\api\OrderStatus;
use argilla\modules\sberbankPayment\components\PayableOrderFactory;
use argilla\order\entity\Order;
use argilla\order\entity\Payment;
use argilla\order\repository\OrderRepository;
use RuntimeException;

class Interactor
{
  protected $orderRepository;

  protected $payableOrderFactory;

  public function __construct()
  {
    $this->orderRepository = new OrderRepository();
    $this->payableOrderFactory = new PayableOrderFactory();
  }

  public function getSuccessUrl($paymentSystemOrderId)
  {
    $payableOrder = $this->payableOrderFactory->buildPayableOrderByPaymentSystemOrderId($paymentSystemOrderId);

    if( !$payableOrder )
      throw new RuntimeException('Не удалось найти заказ с paymentSystemOrderId = '.$paymentSystemOrderId);

    return \Yii::app()->createUrl('payment/success', ['orderId' => $payableOrder->getSiteOrderId()]);
    /*
          $repository = new OrderRepository();

          if( !($order = $repository->getOrderByExternalId($paymentSystemOrderId)) )
            throw new \RuntimeException('Не удалось найти заказа '.$sbrfOrderId);

          $paymentService->payerConfigure($order);
          $orderInfo = $paymentService->getOrderInfo($sbrfOrderId);
          $order->getPayment()->setDetails(array_merge($order->getPayment()->getDetails(), (array) $orderInfo));
          $order->getPayment()->setSystem('sbrf');
          $this->setStatus($order->getPayment(), $orderInfo);
          $order->getPayment()->setAmount($orderInfo->getAmount() / 100);
          $order->getPayment()->setPaymentId($orderInfo->getApprovalCode());
          $repository->updatePayment($order->getPayment());

          $this->retailCrmUpdate($order);*/
  }

  public function getFailedUrl($paymentSystemOrderId)
  {
    $payableOrder = $this->payableOrderFactory->buildPayableOrderByPaymentSystemOrderId($paymentSystemOrderId);

    if( !$payableOrder )
      throw new RuntimeException('Не удалось найти заказ с paymentSystemOrderId = '.$paymentSystemOrderId);

    return \Yii::app()->createUrl('payment/failure', ['orderId' => $payableOrder->getSiteOrderId()]);
    /*    $paymentService = new PaymentService();
        //$paymentService->setLogger($this->logger);

        $repository = new OrderRepository();

        if( !($order = $repository->getOrderByExternalId($sbrfOrderId)) )
          throw new \RuntimeException('Не удалось найти заказа '.$sbrfOrderId);

        //$paymentService->payerConfigure($order);

        $orderInfo = $paymentService->getOrderInfo($sbrfOrderId);
        $order->getPayment()->setDetails(array_merge($order->getPayment()->getDetails(), (array)$orderInfo));
        $order->getPayment()->setStatus(Payment::STATUS_FAILED);
        $repository->updatePayment($order->getPayment());*/
  }

  public function processPaymentsSystemCallback($paymentSystemOrderId, $siteOrderId, $operation, $status)
  {
    //to-do: Добавить работу с подписями
    if( !($order = $this->orderRepository->getOrderById($siteOrderId)) )
      throw new RuntimeException('Не найден заказ с id = '.$siteOrderId);

    $paymentService = $order->getPayment()->getPaymentRequest();
    $paymentResponse = $order->getPayment()->getPaymentResponse();

    /** @var OrderInfo $orderInfo */
    $orderInfo = $paymentService->getOrderInfo();

    $oldStatus = $order->getPayment()->getStatus();

    $orderStatus = $orderInfo->getOrderStatus()->getStatus();
    switch($orderStatus)
    {
      case OrderStatus::NO_PAID:

        //$payment->setStatus(Payment::STATUS_NO_PAID);
        break;

      case OrderStatus::HOLD:
        $paymentResponse->hold();
        break;

      case OrderStatus::PAID:
        $paymentResponse->pay();
        break;

      case 4:
        $paymentResponse->refund();
        break;

      default:
    }

    $newStatus = $order->getPayment()->getStatus();

    if( $oldStatus !== $newStatus )
    {
      $this->orderRepository->updatePayment($order->getPayment());
      $this->retailCrmUpdate($order);
    }

    //$paymentInfo = new OrderStatusAdapter($orderInfo);
    //$paymentInfo->getStatus()
    //$status = $order->getPayment()->getStatus();
    //$this->processPaymentStatus($status);

    //$this->processPaymentStatus($order);

    //Сохраняем старый экжемпляр payment для дальнейшего сравнения

    //$info = $order->getPayment()->getPaymentService()->getOrderInfo();

    // Получаем достуа к Payment и выполняем соотвествующее действие

    // Нужна ли проверка ?
    // if( $order->getPayment()->getPaymentId() != $paymentSystemOrderId )
    //   throw new RuntimeException('Не найден заказ с id = '.$siteOrderId);
    //$payableOrder = $this->payableOrderFactory->buildPayableOrder($order);
/*    switch($status)
    {
      case 0:
        $payableOrder->getPayment()->error();
        break;
      case 1:
        $this->setSuccessStatus($operation, $payableOrder);
        break;

      default:
        throw new RuntimeException('Не верное значение status');
    }*/
  }

  private function processPaymentStatus(PaymentStatusInterface $status)
  {
    //$this->orderRepository->updatePayment($order->getPayment());
    //Вынести в другой класс, поверсить через событие отмены заказа
    //$this->retailCrmUpdate($order);
  }

  private function setSuccessStatus(string $operation, PayableOrderInterface $payableOrder)
  {
    //to-do: забирать информацию у сбера чтобы проверить данные

    switch($operation)
    {
      case 'approved':
        $payableOrder->getPayment()->hold();
        break;

      case 'deposited':
        $payableOrder->getPayment()->pay();
        break;

      case 'refunded':
        $payableOrder->getPayment()->refund();
        break;

      case 'reversed': //Отмена

        break;
    }
  }

  /*  private function setStatus(Payment $payment, OrderInfo $orderInfo)
    {
      switch($orderInfo->getOrderStatus()->getStatus())
      {
        case OrderStatus::NO_PAID:
          $payment->setStatus(Payment::STATUS_NO_PAID);
          break;

        case OrderStatus::HOLD:
          $payment->setStatus(Payment::STATUS_HOLD);
          $payment->setPaidAt(DateTime::createFromFormat(DATE_ATOM, $orderInfo->getDate()));
          break;

        case OrderStatus::PAID:
          $payment->setStatus(Payment::STATUS_PAID);
          $payment->setPaidAt(DateTime::createFromFormat(DATE_ATOM, $orderInfo->getDate()));
          break;

        default:
          $payment->setStatus(Payment::STATUS_FAILED);
          break;
      }
    }*/

  protected function retailCrmUpdate(Order $order)
  {
    //try
    //{
      $retailCrmApi = new RetailCrmApi(false, false);
      $retailCrmApi->updatePaymentByRetailCrmOrderId($order->getRetailCrmId(), $order->getPayment());
      //$retailCrmApi->updatePaymentByExternalId($order->getPayment());
    //}
    //catch(\Exception $exception)
    //{

    //}
  }
}