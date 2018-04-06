<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\sbrf;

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
    $context = stream_context_create([
      'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true
      ]
    ]);

    $this->client = new SBRFClient($config->getWSDLUrl(), ['stream_context' => $context]);
    $this->client->configure($config);
  }

  public function payOrder(\argilla\order\domains\Order $order, $sumWithDeliveryPrice)
  {
    $sum = $sumWithDeliveryPrice ? $order->getTotalSum() : $order->getSum();
    $orderSBRF = $this->client->registerOrder($order->getId(), $sum, $this->formatProductList($order->getProducts()));
    \Yii::app()->request->redirect($orderSBRF->getFormUrl());
  }

  public function getOrderStatusName($sbrfOrderId)
  {
    $result = $this->client->getOrderStatus($sbrfOrderId);

    return $result->getOrderStatus()->getStatusName();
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