<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\order\mapper;

use argilla\order\interfaces\IOrderDelivery;
use argilla\order\entity\Order;
use argilla\order\entity\Payment;
use argilla\order\entity\Product;
use argilla\order\entity\Delivery;
use argilla\order\entity\Buyer;
use argilla\order\entity\Status;
use argilla\order\entity\ProductItem;

class OrderDataMapper
{
  public function getOrderValues(Order $order)
  {
    $values = [
      'external_id' => $order->getExternalId(),
      'retail_crm_id' => $order->getRetailCrmId(),
      'user_id' => $order->getBuyer()->getId(),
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
      'custom_fields' => json_encode($order->getCustomFields()),
    ];

    return $values;
  }

  public function getDeliveryValues(IOrderDelivery $delivery)
  {
    return [
      'delivery_type_id' => $delivery->getTypeId(),
      'delivery_price' => $delivery->getPrice(),
      'address' => $delivery->getAddress(),
      'free_delivery' => $delivery->isFree(),
      'distance' => $delivery->getDistance(),
      'pickpoint_id' => $delivery->getPickpointId()
    ];
  }

  public function getProductValues(Product $product)
  {
    return [
      'name' => $product->getName(),
      'price' => $product->getPrice(),
      'count' => $product->getCount(),
      'discount' => $product->getDiscount(),
      'sum' => $product->getSum(),
      'properties' => $product->getPropertiesJson()
    ];
  }

  public function getProductHistoryValues(Product $product)
  {
    return [
      'order_product_id' => $product->getId(),
      'id' => $product->getOwnerId(),
      'type' => $product->getType(),
      'url' => $product->getUrl(),
      'img' => $product->getImage(),
      'articul' => $product->getArticul(),
      'external_id' => $product->getGuid(),
      'partition_id' => $product->getPartitionId(),
      'product_id' => $product->getProductId()
    ];
  }

  public function getPaymentValues(Payment $payment)
  {
    return [
      'order_id' => $payment->getOrderId(),
      'payment_type_id' => $payment->getTypeId(),
      'status' => $payment->getStatus(),
      'payment_id' => $payment->getPaymentId(),
      'system_id' => $payment->getSystem(),
      'details' => !empty($payment->getDetails()) ? json_encode($payment->getDetails()) : '',
      'amount' => $payment->getAmount(),
      'paid_at' => $payment->getPaidAt() ? $payment->getPaidAt()->format('Y-m-d H:i:s') : '0000-00-00 00:00:00',
      'comment' => $payment->getComment(),
      'system_payment_type_id' => $payment->getPaymentSystem() ? $payment->getPaymentSystem()->getTypeId() : 0,
      'merchant_id' => $payment->getPaymentSystem() ? $payment->getPaymentSystem()->getMerchantId() : 0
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
    $buyer = Buyer::createFromArray($data);

    return $buyer;
  }

  public function getDelivery($data)
  {
    $data = [
      'typeId' => empty($data['delivery_type_id']) ? null : $data['delivery_type_id'],
      'address' => empty($data['address']) ? null : $data['address'],
      'price' => empty($data['sum']) ? null : $data['sum'],
      'free' => empty($data['free_delivery']) ? null : $data['free_delivery'],
      'pickpointId' => empty($data['pickpoint_id']) ? null : $data['pickpoint_id']
    ];
    $delivery = Delivery::createFromArray($data);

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

    $status = Status::createFromArray($data);

    return $status;
  }

  public function getProduct($data)
  {
    $product = Product::createFromArray($data);

    return $product;
  }

  public function getProductItemValue(ProductItem $productItem)
  {
    return [
      'type' => $productItem->getType(),
      'pk' => $productItem->getPk(),
      'name' => $productItem->getName(),
      'amount' => $productItem->getAmount(),
      'price' => $productItem->getPrice(),
      'value' => $productItem->getValue(),
    ];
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