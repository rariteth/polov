<?php
namespace argilla\tests\actual\order\components\sberbank;

use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;
use argilla\modules\paymentSystem\abstracts\PaymentInterface;
use argilla\modules\paymentSystem\abstracts\PaymentServiceInterface;
use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;

class TestSberbankPaymentService implements PaymentServiceInterface
{
  public function __construct(PaymentSystemInterface $paymentSystem)
  {
  }

  public function setOrder(PayableOrderInterface $order)
  {
    // TODO: Implement setOrder() method.
  }

  public function createPaymentUrl(): ?string
  {
    return 'sberbankPaymentUrl';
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