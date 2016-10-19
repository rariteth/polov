<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\ext\order\mapper;

use argilla\ext\order\domains\Order;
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
      'sum' => $order->getSum(),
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

  public function getBuyer($data)
  {
    $data = [
      'id' => empty($data['user_id']) ? null : $data['user_id'],
      'name' => empty($data['name']) ? null : $data['name'],
      'email' => empty($data['email']) ? null : $data['email'],
      'phone' => empty($data['phone']) ? null : $data['phone'],
      'ip' => empty($data['ip']) ? null : $data['ip'],
    ];
    $buyer = \argilla\ext\order\domains\Buyer::createFromArray($data);
    return $buyer;
  }

  public function getDelivery($data)
  {
    $data = [
      'typeId' => empty($data['delivery_type_id']) ? null : $data['delivery_type_id'],
      'address' => empty($data['address']) ? null : $data['address'],
      'price' => empty($data['sum']) ? null : $data['sum'],
    ];
    $delivery = \argilla\ext\order\domains\Delivery::createFromArray($data);
    return $delivery;
  }

  public function getStatus($data)
  {
    $data = [
      'id' => empty($data['id']) ? null : $data['id'],
      'name' => empty($data['name']) ? null : $data['name'],
      'sysname' => empty($data['sysname']) ? null : $data['sysname'],
      'statusExport' => empty($data['status_export']) ? null : $data['status_export'],
      'statusForUser' => empty($data['status_for_user']) ? null : $data['status_for_user'],
      'visible' => empty($data['visible']) ? null : $data['visible'],
      'deleted' => empty($data['deleted']) ? null : $data['deleted'],
    ];

    $status = \argilla\ext\order\domains\Status::createFromArray($data);
    return $status;
  }

  public function getProduct($data)
  {
    $json = json_decode($data['json'], true);
    $product = \argilla\ext\order\domains\Product::createFromArray($data);
    return $product;
  }

  public function getOrderObject(array $data)
  {
    $data = [
      'id' => $this->v($data, 'id'),
      'externalId' => $this->v($data, 'external_id'),
      'type' => $this->v($data, 'type'),
      'sum' => $this->v($data, 'sum'),
      'createdAt' => \DateTime::createFromFormat('Y-m-d H:i:s', $this->v($data, 'date_create')),
      'comment' => $this->v($data, 'comment'),
      'managerComment' => $this->v($data, 'order_comment'),
    ];
    $order = new Order();
    $order->load($data);
    return $order;
  }


  private function v($data, $key, $defaultValue = null)
  {
    return empty($data[$key]) ? $defaultValue : $data[$key];
  }
}