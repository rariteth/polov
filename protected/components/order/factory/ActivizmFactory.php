<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\order\factory;

use argilla\order\domains\Buyer;
use argilla\order\domains\Delivery;
use argilla\order\domains\Product;
use argilla\order\domains\Order;
use argilla\ext\activizm\Client;


class ActivizmFactory
{
  /**
   * @param array $response
   *
   * @return Buyer
   */
  public static function createBuyer($response)
  {
    $data = [
      'name' => $response['clientLastName'].' '.$response['clientPatronymicName'].' '.$response['clientFirstName'],
      'email' => $response['clientEmail'],
      'phone' => $response['clientPhone'],
    ];

    return Buyer::createFromArray($data);
  }

  public static function createDelivery($response)
  {
    $deliveryTypesMap = [
      1 => 2,
      2 => 1,
      3 => 4,
    ];
    $type = isset($deliveryTypesMap[$response['deliveryType']]) ? $deliveryTypesMap[$response['deliveryType']] : null;
    $data = [
      'typeId' => $type,
      'address' => $response['address'],
      'sum' => 0,
    ];

    return Delivery::createFromArray($data);
  }

  public static function createProduct($requestItem)
  {
    $productId = $requestItem['xmlOfferId'];
    $product = static::getProduct($productId);
    $offer = static::getOffer($productId);
    $item = isset($offer) ? $offer : $product;

    $data = [
      'type' => isset($offer) ? 'ProductOffer' : 'Product',
      'ownerId' => $item['id'],
      'name' => $item['name'],
      'articul' => $item['articul'],
      'price' => $requestItem['price'],
      'count' => $requestItem['count'],
      'sum' => $requestItem['sum']
    ];

    if( !empty($offer['sync_id']) )
      $data['guid'] = $offer['sync_id'];

    if( empty($data['guid']) && !empty($product['sync_id']) )
      $data['guid'] = $product['sync_id'];

    return Product::createFromArray($data);
  }

  public static function createOrder($response)
  {
    $buyer = static::createBuyer($response);
    $delivery = static::createDelivery($response);
    $products = array_map(function ($item)
    {
      return static::createProduct($item);
    }, $response['orderItems']);

    $commentVariants = array_reduce($response['orderItems'], function ($comment, $item)
    {
      if( isset($item['variant']) )
        $comment .= "{$item['title']}(#{$item['xmlOfferId']}) - {$item['variant']}".PHP_EOL;

      return $comment;
    }, '');

    $comment = 'Заказ от партнера: '.PHP_EOL."Activizm  id: {$response['orderNumber']} ".PHP_EOL.'---------'.PHP_EOL;
    $comment .= 'Комментарий покупателя:'.PHP_EOL.$response['orderNotes'].PHP_EOL.'---------'.PHP_EOL;
    if( !empty($commentVariants) )
      $comment .= 'Варианты товаров: '.PHP_EOL.$commentVariants;

    $data = [
      'buyer' => $buyer,
      'delivery' => $delivery,
      'products' => $products,
      'sum' => $response['sum'],
      'comment' => $comment,
    ];
    $order = Order::createFromArray($data);
    $order->setCreatedAt(\DateTime::createFromFormat('Y-m-d H:i:s', $response['createdAt']));
    $order->calcSum();
    $order->setExternal('activizm', $response['orderNumber']);
    $order->getStatus()->setStatusExport('waiting');

    return $order;
  }

  public static function getProduct($productId)
  {
    $command = \Yii::app()->getDb()->createCommand();
    $command->from('{{product}} AS product');
    $command->where('product.dump = 1 AND product.id = :id', [':id' => $productId]);
    $product = $command->queryRow();

    return empty($product) ? null : $product;
  }

  public static function getOffer($productId)
  {
    $command = \Yii::app()->getDb()->createCommand();
    $command->from('{{product_offer}} AS offer');
    $command->where('offer.dump = 1 AND offer.product_id = :id', [':id' => $productId]);
    $offers = $command->queryAll();

    return empty($offers) ? null : current($offers);
  }
}