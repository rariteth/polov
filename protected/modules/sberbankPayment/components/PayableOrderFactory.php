<?php

namespace argilla\modules\sberbankPayment\components;

use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;
use argilla\modules\paymentSystem\abstracts\PayableOrderFactoryInterface;
use argilla\modules\paymentSystem\components\Currency;
use argilla\modules\paymentSystem\components\order\PayableOrder;
use argilla\order\entity\Order;
use argilla\order\repository\OrderRepository;

class PayableOrderFactory implements PayableOrderFactoryInterface
{
  public function buildPayableOrder($order): PayableOrderInterface
  {
    /** @var Order $order */
    return $this->createFromOrder($order);
  }

  public function buildPayableOrderByPaymentSystemOrderId(string $paymentSystemId): ?PayableOrderInterface
  {
    $repository = new OrderRepository();
    $order = $repository->getOrderByExternalId($paymentSystemId);

    return $order ? $this->createFromOrder($order) : null;
  }

  private function createFromOrder(Order $order): PayableOrderInterface
  {
    $payableOrder = new PayableOrder($order);
    $payableOrder->setCurrency(new Currency(643));

    return $payableOrder;
  }
}