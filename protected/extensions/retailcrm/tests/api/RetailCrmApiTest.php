<?php

namespace argilla\ext\retailCrm\tests\api;

use argilla\ext\retailCrm\components\api\RetailCrmApi;
use argilla\order\entity\Payment;
use argilla\order\repository\OrderRepository;
use PHPUnit\Framework\TestCase;

class RetailCrmApiTest extends TestCase
{
  public function testUpdatePaymentByExternalId()
  {
    $orderRepository = new OrderRepository();
    $order = $orderRepository->getOrderById('2039');
    $payment = $order->getPayment();

    $api = new RetailCrmApi();
    $api->updatePaymentByRetailCrmOrderId($order->getRetailCrmId(), $payment);
  }
}
