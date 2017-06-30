<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\order\factory;

use argilla\order\domains\Order;
use argilla\order\domains\Payment;
use argilla\order\domains\Product;
use argilla\order\domains\Delivery;
use argilla\order\domains\Buyer;
use argilla\order\domains\Status;

class WikimartFactory
{
  public static function createBuyer($buyer)
  {
    if( !isset($buyer) )
    {
      return new Buyer();
    }

    $data = [
      'name' => $buyer->name,
      'email' => $buyer->email,
      'phone' => empty($buyer->phones) ? null : reset($buyer->phones),
    ];

    return Buyer::createFromArray($data);
  }

  public static function createDelivery($delivery)
  {
    $address = [
      !empty($delivery->region) ? " {$delivery->region} " : '',
      !empty($delivery->city) ? " г. {$delivery->city} " : '',
      !empty($delivery->street) ? " ул. {$delivery->street} " : '',
      !empty($delivery->house) ? " д. {$delivery->house} " : '',
      !empty($delivery->building) ? " стр. {$delivery->building} " : '',
      !empty($delivery->apartment) ? " кв. {$delivery->apartment} " : '',
    ];

    $data = [
      'typeId' => $delivery->type == 'Самовывоз' ? Delivery::TYPE_SELF : Delivery::TYPE_MOSCOW,
      'address' => implode(' ', $address),
    ];

    return Delivery::createFromArray($data);
  }

  public static function createPayment($payment)
  {
    $list = [
      "cashless" => 2, //Банковский перевод
      "cash" => 1, //Наличными
      "card" => 8, //Оплата банковской картой при получении
    ];
    $type = isset($list[$payment->serviceCode]) ? $list[$payment->serviceCode] : Payment::TYPE_ECASH;

    return Payment::createFromArray([
      'typeId' => $type,
    ]);
  }

  public static function createProduct($item)
  {
    $offer = static::getOffer($item->offerId);
    $product = static::getProduct($offer['product_id']);

    $data = [
      'type' => 'ProductOffer',
      'ownerId' => $offer['id'],
      'name' => $offer['name'],
      'articul' => $offer['articul'],
      'price' => $item->price,
      'count' => $item->quantity,
    ];

    if( !empty($offer['sync_id']) )
      $data['guid'] = $offer['sync_id'];

    if( empty($data['guid']) && !empty($product['sync_id']) )
      $data['guid'] = $product['sync_id'];

    $product = Product::createFromArray($data);
    $product->calcSum();

    return $product;
  }

  public static function createOrder($orderData)
  {
    $buyer = static::createBuyer($orderData->buyer);
    $delivery = static::createDelivery($orderData->delivery);
    $products = array_map(function ($position)
    {
      return static::createProduct($position);
    }, $orderData->positions);
    $payment = static::createPayment($orderData->payment);

    $comment = 'Заказ от партнера: '.PHP_EOL."Wikimart  id: {$orderData->id} ".PHP_EOL.'---------'.PHP_EOL;
    $comment .= 'Комментарий покупателя:'.PHP_EOL.$orderData->delivery->comment.PHP_EOL.'---------'.PHP_EOL;

    $data = [
      'buyer' => $buyer,
      'delivery' => $delivery,
      'products' => $products,
      'comment' => $comment,
      'payment' => $payment,
    ];
    $order = Order::createFromArray($data);
    $order->setExternal('wikimart', $orderData->id);
    $order->setCreatedAt(\DateTime::createFromFormat(\DateTime::ISO8601, $orderData->createTime));
    $order->getStatus()->setStatusExport(Status::EXPORT_STATUS_WAITING);
    $order->calcSum();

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
    $command->where('offer.dump = 1 AND offer.id = :id', [':id' => $productId]);
    $offers = $command->queryAll();

    return empty($offers) ? null : current($offers);
  }
}