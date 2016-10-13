<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\ext\order\mapper;

use argilla\ext\order\interfaces\IDelivery;
use argilla\ext\order\interfaces\IOrder;
use argilla\ext\order\interfaces\IProduct;

class OrderDataMapper
{
  public function getOrderValues(IOrder $order)
  {
    $values = [
      'external_id' => $order->getExternalId(),
      'user_id' => null,
      'name' => $order->getBuyer()->getName(),
      'email' => $order->getBuyer()->getEmail(),
      'phone' => $order->getBuyer()->getPhone(),
      'address' => $order->getDelivery()->getAddress(),
      'comment' => $order->getComment(),
      'type' => $order->getType(),
      'sum' => $order->getTotalSum(),
      'ip' => $order->getBuyer()->getIp(),
      'date_create' => $order->getCreatedAt()->format('Y-m-d H:i:s'),
      'status_id' => $order->getStatus()->getId(),
      'order_comment' => $order->getManagerComment(),
      'deleted' => $order->getStatus()->isDeleted(),
      'status_export' => $order->getStatus()->getStatusExport(),
      'status_for_user' => $order->getStatus()->getStatusForUser(),
    ];

    return $values;
  }

  public function getDeliveryValues(IDelivery $delivery)
  {
    return [
      'delivery_type_id' => $delivery->getTypeId(),
      'delivery_price' => $delivery->getSum(),
      'address' => $delivery->getAddress(),
    ];
  }

  public function getProductValues(IProduct $product)
  {
    return [
      'name' => $product->getName(),
      'price' => $product->getPrice(),
      'count' => $product->getCount(),
      'discount' => $product->getDiscount(),
      'sum' => $product->getSum(),
    ];
  }

  public function getProductHistoryValues(IProduct $product)
  {
    return [
      'id' => $product->getOwnerId(),
      'type' => $product->getType(),
      'url' => $product->getUrl(),
      'img' => $product->getImage(),
      'articul' => $product->getArticul(),
      'other_json' => json_encode(['productSyncId' => $product->getProductGuid(), 'offerSyncId' => $product->getOfferGuid()]),
    ];
  }


  public function getProduct($product = [], $productHistory = [])
  {
    $product = array_merge($product, $productHistory);
    $product = \argilla\ext\order\domains\Product::createFromArray($product);

    return $product;
  }
}