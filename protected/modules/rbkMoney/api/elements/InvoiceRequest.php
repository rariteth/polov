<?php
namespace argilla\modules\rbkMoney\api\elements;

use argilla\modules\rbkMoney\api\Config;
use argilla\order\entity\Order;
use DateTime, DateInterval;

class InvoiceRequest implements \JsonSerializable
{
  public $shopId;

  //public $externalId;

  public $currency;

  public $cart = [];

  public $amount;

  public $product;

  public $description = '';

  public $metaData = [];

  public function setUpByConfig(Config $config)
  {
    $this->shopId = $config->getShopIp();
    $this->currency = $config->getCurrency();
  }

  public function setUpCartByOrder(Order $order)
  {
    $this->amount = $order->getTotalSum() * 100;

    $this->product = 'Заказ №'.$order->number;
    $this->metaData = [
      'orderId' => $order->number
    ];

    foreach($order->getProducts() as $product) {
      $this->cart[] = [
        'product' => $product->getName(),
        'quantity' => $product->getCount(),
        'price' => $product->getPrice() * 100
      ];
    }
  }

  private function getDueData()
  {
    $dateTime = new DateTime();
    $dateTime->add(new DateInterval("P5M")); // текущее время + 5 минут
    return $dateTime->format(DateTime::ATOM);
  }

  public function jsonSerialize()
  {
    return [
      'shopID' => $this->shopId,
      //'externalID' => $this->externalId,
      'dueDate' => $this->getDueData(),
      'amount' => $this->amount,
      'currency' => $this->currency,
      'product' => $this->product,
      'description' => $this->description,
      'cart' => $this->cart,
      'metadata' => $this->metaData
    ];
  }
}