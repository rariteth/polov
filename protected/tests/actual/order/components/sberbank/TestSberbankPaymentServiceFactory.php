<?php
namespace argilla\tests\actual\order\components\sberbank;

use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;
use argilla\modules\paymentSystem\abstracts\PaymentInterface;
use argilla\modules\paymentSystem\abstracts\PaymentServiceFactoryInterface;
use argilla\modules\paymentSystem\abstracts\PaymentServiceInterface;
use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;
use argilla\modules\sberbankPayment\components\PayableOrderFactory;

class TestSberbankPaymentServiceFactory implements PaymentServiceFactoryInterface
{
  protected $paymentSystem;

  protected $payableOrderFactory;

  public function __construct(PaymentSystemInterface $paymentSystem)
  {
    $this->paymentSystem = $paymentSystem;
    $this->payableOrderFactory = new PayableOrderFactory();
  }

  public function createPaymentService(): PaymentServiceInterface
  {
    return new TestSberbankPaymentService($this->paymentSystem);
  }

  public function createPayment(): PaymentInterface
  {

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