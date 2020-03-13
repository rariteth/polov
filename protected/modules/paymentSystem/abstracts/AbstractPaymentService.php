<?php
namespace argilla\modules\paymentSystem\abstracts;

use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;
use http\Exception\RuntimeException;

abstract class AbstractPaymentService implements PaymentServiceInterface
{
  protected $paymentSystem;

  protected $payment;

  protected $order;

  public function __construct(PaymentSystemInterface $paymentSystem)
  {
    $this->paymentSystem = $paymentSystem;
    $this->payment = $this->createPayment();
  }

  public function setOrder(PayableOrderInterface $order)
  {
    $this->order = $order;
  }

  public function getOrderInfo()
  {
    $this->checkSetAndSetOrder();
    return $this->payment->getOrderInfo();
  }

  public function createPaymentUrl(): string
  {
    $this->checkSetAndSetOrder();
    return $this->payment->createPaymentUrl();
  }

  public function captureHold()
  {
    $this->checkSetAndSetOrder();
    $this->payment->hold();
  }

  public function refund()
  {
    $this->checkSetAndSetOrder();
    $this->payment->refund();
  }

  protected function checkSetAndSetOrder()
  {
    if( is_null($this->order) )
      throw new RuntimeException('Ошибка, не задан заказ!');

    $this->payment->setOrder($this->order);
  }

  abstract protected function createPayment(): PaymentInterface;
}