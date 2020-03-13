<?php

namespace argilla\modules\paymentSystem\abstracts;

use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;

interface PayableOrderFactoryInterface
{
  public function buildPayableOrder($order): PayableOrderInterface;

  public function buildPayableOrderByPaymentSystemOrderId(string $paymentSystemOrderId): ?PayableOrderInterface;
}