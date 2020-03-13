<?php

namespace argilla\modules\paymentSystem\components\order;

use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;
use argilla\modules\paymentSystem\abstracts\order\PayableOrderPaymentInterface;
use argilla\modules\paymentSystem\abstracts\order\PaymentInfoInterface;
use argilla\modules\paymentSystem\abstracts\order\PaymentStatusInterface;
use argilla\order\entity\Payment;

class PayableOrderPayment implements PayableOrderPaymentInterface, PaymentInfoInterface
{
  private $order;

  private $payment;

  private $paymentStatus;

  public function __construct(PayableOrderInterface $order, Payment $payment)
  {
    $this->order = $order;
    $this->payment = $payment;
    $this->paymentStatus = new PaymentStatus();
  }

  public function getStatus(): PaymentStatusInterface
  {
    return $this->paymentStatus;
  }

  public function invoice(): void
  {
    $this->paymentStatus->setInvoiced();
    $this->payment->setAmount($this->order->getSum()->getFloatValue());
    $this->payment->setStatus(Payment::STATUS_INVOICED);
  }

  public function pay(): void
  {
    $this->paymentStatus->setPayed();

    $this->payment->setStatus(Payment::STATUS_PAID);
    //to-do: сумму брать не из заказа а из платежной системы
    $this->payment->setAmount($this->order->getSum()->getFloatValue());
    $this->payment->setPaidAt(new \DateTime);
    //$this->payment->setPaidAt(\DateTime::createFromFormat(DATE_ATOM, $orderInfo->getDate()));
  }

  public function hold(): void
  {
    $this->paymentStatus->setHeld();
    //to-do: сумму брать не из заказа а из платежной системы
    $this->payment->setAmount($this->order->getSum()->getFloatValue());
    $this->payment->setStatus(Payment::STATUS_HOLD);
    $this->payment->setPaidAt(new \DateTime);
  }

  public function captureHold(): void
  {
    $this->paymentStatus->setPayed();
    //to-do: сумму брать не из заказа а из платежной системы
    $this->payment->setAmount($this->order->getSum()->getFloatValue());
    $this->payment->setStatus(Payment::STATUS_PAID);
    $this->payment->setPaidAt(new \DateTime);
  }

  public function refund(): void
  {
    $this->paymentStatus->setRefunded();
    //to-do: сумму брать не из заказа а из платежной системы
    $this->payment->setAmount($this->order->getSum()->getFloatValue());
    $this->payment->setStatus(Payment::STATUS_REFUND);
    $this->payment->setPaidAt(new \DateTime);
  }

  public function error(): void
  {
    $this->paymentStatus->setError();
    $this->payment->setStatus(Payment::STATUS_ERROR);
    $this->payment->setPaidAt(new \DateTime);
  }
}