<?php

namespace argilla\modules\poscredit;

use argilla\core\sign\Sign;

class PaymentService implements \argilla\modules\paymentSystem\abstracts\PaymentServiceInterface
{
  private $paymentSystem;

  private $order;

  public function __construct(\argilla\modules\paymentSystem\abstracts\PaymentSystemInterface $paymentSystem)
  {
    $this->paymentSystem = $paymentSystem;
  }

  public function setOrder(\argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface $order)
  {
    $this->order = $order;
  }

  public function createPaymentUrl(): ?string
  {
    $orderId = $this->order->getSiteOrderId();
    $sign = Sign::getInstance()->sign($orderId);

    return \Yii::app()->createUrl('poscredit/payment', ['order' => $orderId, 'sign' => $sign]);
  }

  public function captureHold(): void
  {
    // TODO: Implement captureHold() method.
  }

  public function refund(): void
  {
    // TODO: Implement refund() method.
  }

  public function getOrderInfo()
  {
    // TODO: Implement getOrderInfo() method.
  }

}