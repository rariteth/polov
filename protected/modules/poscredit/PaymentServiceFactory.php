<?php

namespace argilla\modules\poscredit;

use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;
use argilla\modules\paymentSystem\abstracts\PaymentInterface;
use argilla\modules\paymentSystem\abstracts\PaymentServiceFactoryInterface;
use argilla\modules\paymentSystem\abstracts\PaymentServiceInterface;
use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;
use argilla\modules\sberbankPayment\components\PayableOrderFactory;

class PaymentServiceFactory implements PaymentServiceFactoryInterface
{
  private $paymentSystem;

  private $payableOrderFactory;

  public function __construct(PaymentSystemInterface $paymentSystem)
  {
    $this->paymentSystem = $paymentSystem;
    $this->payableOrderFactory = new PayableOrderFactory();
  }


  public function buildPayableOrder($order): PayableOrderInterface
  {
    return $this->payableOrderFactory->buildPayableOrder($order);
  }

  public function buildPayableOrderByPaymentSystemOrderId(string $paymentSystemOrderId): ?PayableOrderInterface
  {
    // TODO: Implement buildPayableOrderByPaymentSystemOrderId() method.
  }

  public function createPaymentService(): PaymentServiceInterface
  {
    return new PaymentService($this->paymentSystem);
  }

  public function createPayment(): PaymentInterface
  {
    // TODO: Implement createPayment() method.
  }

}