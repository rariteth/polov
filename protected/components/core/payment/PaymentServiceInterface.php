<?php
namespace argilla\core\payment;

use argilla\order\entity\Order;
use argilla\order\interfaces\PickpointManagerInterface;

interface PaymentServiceInterface
{
  public function getPaymentUrl(Order $order) : ?string;

  public function payerConfigure(Order $order);
}