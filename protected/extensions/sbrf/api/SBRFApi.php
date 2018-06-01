<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\sbrf\api;

use argilla\ext\sbrf\Config;
use argilla\order\interfaces\IProduct;
use argilla\order\domains\Order;
class SBRFApi
{
  private $client;

  /**
   * SBRFApi constructor.
   *
   * @param Config $config
   */
  public function __construct(Config $config)
  {
    $this->client = new SBRFClient($config->getWSDLUrl());
    $this->client->configure($config);
  }

  public function getPaymentUrl(Order $order, $sumWithDeliveryPrice)
  {
    $sum = $sumWithDeliveryPrice ? $order->getTotalSum() : $order->getSum();
    $orderSBRF = $this->client->registerOrder($order->getId(), $sum, $this->createOrderBundle($order, $sumWithDeliveryPrice));

    return $orderSBRF->getFormUrl();
  }

  /**
   * @param $sbrfOrderId
   *
   * @return OrderInfo
   * @throws \Exception
   */
  public function getOrderInfo($sbrfOrderId)
  {
    return $this->client->getOrderStatus($sbrfOrderId);
  }

  /**
   * @param Order $order
   * @param $sumWithDeliveryPrice
   *
   * @return OrderBundle
   */
  private function createOrderBundle(Order $order, $sumWithDeliveryPrice)
  {
    $bundle = OrderBundle::createByOrder($order);
    if( $sumWithDeliveryPrice )
      $bundle->addDeliveryItem($order->getDelivery()->getPrice());
    return $bundle;
  }
}