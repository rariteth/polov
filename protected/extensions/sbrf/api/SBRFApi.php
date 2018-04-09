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

  public function getPaymentUrl(\argilla\order\domains\Order $order, $sumWithDeliveryPrice)
  {
    $sum = $sumWithDeliveryPrice ? $order->getTotalSum() : $order->getSum();
    $orderSBRF = $this->client->registerOrder($order->getId(), $sum, $this->formatProductList($order->getProducts()));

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
   * @param IProduct[] $products
   *
   * @return array
   */
  private function formatProductList($products)
  {
    $productList = [];
    foreach($products as $product)
    {
      $productList[] = [
        'name' => $product->getName(),
        'value' => $product->getPrice()
      ];
    }
    return $productList;
  }
}