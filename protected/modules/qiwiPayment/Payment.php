<?php
namespace argilla\modules\qiwiPayment;

use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;
use argilla\modules\paymentSystem\abstracts\PaymentInterface;
use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;

class Payment implements PaymentInterface
{
  public function __construct(PaymentSystemInterface $paymentSystem)
  {
  }

  public function setOrder(PayableOrderInterface $order)
  {
    // TODO: Implement setOrder() method.
  }

  public function createPaymentUrl()
  {
    // TODO: Implement createPaymentUrl() method.
  }

  public function hold()
  {
    // TODO: Implement captureHold() method.
  }

  public function refund()
  {
    // TODO: Implement refund() method.
  }

}
