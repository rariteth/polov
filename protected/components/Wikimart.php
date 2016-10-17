<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

use Wikimart\MerchantAPIClient\Client;
use argilla\ext\order\interfaces\IOrderRepository;
use argilla\ext\order\domains\Order;
use argilla\ext\order\domains\Product;
use argilla\ext\order\domains\Delivery;
use argilla\ext\order\domains\Buyer;
use argilla\ext\order\domains\Status;

class Wikimart
{
  /** @var  \Wikimart\MerchantAPIClient\Client */
  private $client;

  /** @var  \argilla\ext\order\interfaces\IOrderRepository */
  private $repository;

  /**
   * Wikimart constructor.
   *
   * @param \Wikimart\MerchantAPIClient\Client $client
   * @param \argilla\ext\order\interfaces\IOrderRepository $repository
   */
  public function __construct(Client $client, IOrderRepository $repository)
  {
    $this->client = $client;
    $this->repository = $repository;
  }

  public static function createBuyer($buyer)
  {
    $data = [
      'name' => $buyer->name,
      'email' => $buyer->email,
      'phone' => empty($buyer->phones) ? null : reset($buyer->phones),
    ];
    $buyer = new Buyer();
    $buyer->load($data);
    return $buyer;
  }

  public static function createDelivery($delivery)
  {
    $data = [
      'address' => $delivery->region . ' ' . $delivery->city . ' ' . $delivery->address
    ];
    $delivery = new Delivery();
    $delivery->load($data);
    return $delivery;
  }

  public static function createProduct($product)
  {
    $data = [
      'type' => 'ProductOffer',
      'ownerId' => $product->offerId,
      'name' => $product->name,
      'articul' => $product->article,
      'price' => $product->price,
    ];
    $product = new Product();
    $product->load($data);
    $product->calcSum();
    return $product;
  }

  public static function createOrder($orderData)
  {
    $buyer = static::createBuyer($orderData->buyer);
    $delivery = static::createDelivery($orderData->delivery);
    $products = array_map(function($position){
      return static::createProduct($position);
    }, $orderData->positions);

    $data = [
      'type' => 'wikimart',
      'externalId' => $orderData->id,
      'buyer' => $buyer,
      'delivery' => $delivery,
      'products' => $products,
    ];
    $order = new Order();
    $order->load($data);
    return $order;
  }

  public function isOrderExists($wikimartId)
  {
    return Yii::app()->db->createCommand()
      ->select('id')
      ->from('{{order}}')
      ->where('external_id = :id AND type = :type', [':id' => $wikimartId, ':type' => 'wikimart'])
      ->queryScalar();
  }

  public function createOrderByWikimartOrderId($orderId)
  {
    $orderData = $this->client->methodGetOrder($orderId)->getData();
    $order = static::createOrder($orderData);
    $order->getStatus()->setStatusExport('wait');
    $order->calcSum();
    if(!$this->isOrderExists($orderId))
    {
      $this->repository->createOrder($order);
      return true;
    }
    return false;
  }

  public function cancelOrderByWikimartOrderId($orderId)
  {
    //TODO: Отмена заказа
  }
}