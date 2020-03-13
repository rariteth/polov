<?php

namespace argilla\modules\sberbankPayment;

use argilla\core\logger\Logger;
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

  public function createPaymentService(): PaymentServiceInterface
  {
    $paymentService = new PaymentService($this->paymentSystem);
    $paymentService->setLogger(new Logger('sberbank_payment.log'));

    return $paymentService;
  }

  public function createPayment(): PaymentInterface
  {
    $payment = new Payment($this->paymentSystem);
    $payment->setLogger(new Logger('sberbank_payment.log'));
    return $payment;
  }

  public function buildPayableOrder($order): PayableOrderInterface
  {
    return $this->payableOrderFactory->buildPayableOrder($order);
  }

  public function buildPayableOrderByPaymentSystemOrderId(string $paymentSystemOrderId): ?PayableOrderInterface
  {
    return $this->payableOrderFactory->buildPayableOrderByPaymentSystemOrderId($paymentSystemOrderId);
  }
}