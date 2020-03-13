<?php

namespace argilla\modules\paymentSystem\tests\components;

use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;
use argilla\modules\paymentSystem\abstracts\PaymentInterface;
use argilla\modules\paymentSystem\abstracts\PaymentServiceFactoryInterface;
use argilla\modules\paymentSystem\abstracts\PaymentServiceInterface;
use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;

class PaymentServiceFactory implements PaymentServiceFactoryInterface
{
  public function __construct(PaymentSystemInterface $paymentSystem)
  {
  }

  public function createPaymentService(): PaymentServiceInterface
  {
    // TODO: Implement createPaymentService() method.
  }

  public function createPayment(): PaymentInterface
  {
    // TODO: Implement createPayment() method.
  }

  public function buildPayableOrder($order): PayableOrderInterface
  {
    // TODO: Implement buildPayableOrder() method.
  }

  public function buildPayableOrderByPaymentSystemOrderId(string $paymentSystemOrderId): ?PayableOrderInterface
  {
    // TODO: Implement buildPayableOrderByPaymentSystemOrderId() method.
  }


}