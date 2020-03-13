<?php
namespace argilla\modules\qiwiPayment;

use argilla\modules\paymentSystem\abstracts\PaymentServiceInterface;
use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;
use argilla\order\entity\Order;

class PaymentService implements PaymentServiceInterface
{
  public function __construct(PaymentSystemInterface $paymentSystem)
  {
  }

  public function createPaymentUrl(Order $order): void
  {
    // TODO: Implement makePayment() method.
  }

}