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

  public function __construct()
  {
    $config = new Config();
    $config->setLogin('pro-uyut-api');
    $config->setPassword('pro-uyut');
    $config->setDebugMode(true);
    $config->setReturnUrl(\Yii::app()->createAbsoluteUrl());
    $config->setDescriptionTemplate('Оплата заказа №{orderId} на сайте '.\Yii::app()->name);

    $this->client = new SBRFClient();
    $this->client->configure($config);
  }

  public function payOrder(\argilla\order\domains\Order $order)
  {
    $orderSBRF = $this->client->registerOrder($order->getId(), $order->getSum(), $this->formatProductList($order->getProducts()));
    \Yii::app()->request->redirect($orderSBRF->getFormUrl());
  }

  public function getOrderStatusName($orderId)
  {
    $result = $this->client->getOrderStatus('ce485d31-d9f8-7f69-ce48-5d3104b0b56b');

    $name = $result->getOrderStatus()->getStatusName();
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