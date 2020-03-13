<?php

namespace argilla\modules\sberbankPayment\components\api;

use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;

class SBRFApi
{
  private $client;

  private $config;

  public function __construct(ApiConfig $config)
  {
    $this->config = $config;
    $this->client = new SBRFClient($config->getWSDLUrl());
    $this->client->configure($this->config);
  }

  public function registerOrder(PayableOrderInterface $order): \argilla\modules\sberbankPayment\components\api\Order
  {
    if( $this->config->isUseHold() )
      $orderSBRF = $this->client->registerOrderPreAuth($order->getSiteOrderId(), $order->getSum(), $this->createOrderBundle($order));
    else
      $orderSBRF = $this->client->registerOrder($order->getSiteOrderId(), $order->getSum(), $this->createOrderBundle($order));

    return $orderSBRF;
  }

  public function getOrderInfo(string $paymentSystemOrderId): \argilla\modules\sberbankPayment\components\api\OrderInfo
  {
    return $this->client->getOrderStatus($paymentSystemOrderId);
  }

  public function capturePayment(PayableOrderInterface $order): void
  {
    if( !$this->config->isUseHold() )
      return;

    $this->client->depositOrder($order->getPaymentSystemOrderId(), $order->getSum());
  }

  public function refund(PayableOrderInterface $order): void
  {
    $this->client->refundOrder($order->getPaymentSystemOrderId(), $order->getSum());
  }

  private function createOrderBundle(PayableOrderInterface $order): OrderBundle
  {
    return OrderBundle::createByOrder($order);
  }
}