<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\order\repository;

use argilla\ext\order\domains\Buyer;
use argilla\ext\order\domains\Delivery;
use argilla\ext\order\domains\Order;
use argilla\ext\order\domains\Product;
use argilla\ext\order\domains\Status;
use argilla\ext\order\interfaces\IOrder;
use argilla\ext\order\interfaces\IOrderRepository;
use argilla\ext\order\interfaces\IProduct;

class OrderRepository implements IOrderRepository
{
  private $daoOrder;

  public function __construct()
  {
    $this->daoOrder = new \DaoOrder();
  }

  public function isSetOrder($orderId)
  {
    return $this->daoOrder->getOrderByAttribute(['id' => $orderId], true) ? true : false;
  }

  /**
   * @param $orderId
   *
   * @return Order|null
   */
  public function getOrderById($orderId)
  {
    if( !$orderData = $this->daoOrder->getOrderByAttribute(['id' => $orderId], true) )
      return null;

    $order = new Order();
    $order->setId($orderData['id']);
    $order->setExternalId($orderData['external_id']);
    $order->setType($orderData['type']);
    $order->setSum($orderData['sum']);
    $order->setCreatedAt(\DateTime::createFromFormat('Y-m-d H:i:s', $orderData['date_create']));
    $order->setManagerComment($orderData['order_comment']);
    $order->setComment($orderData['comment']);

    $statuses = $this->daoOrder->getOrderStatusesByAttributes([], false, 'id');
    $status = new Status();
    $status->setId($orderData['status_id']);
    $status->setName($statuses[$orderData['status_id']]['name']);
    $status->setSysname($statuses[$orderData['status_id']]['sysname']);
    $status->setStatusExport($orderData['status_export']);
    $status->setStatusForUser($orderData['status_for_user']);
    $status->setDeleted($orderData['deleted']);
    $status->setVisible($statuses[$orderData['status_id']]['visible']);
    $order->setStatus($status);

    $buyer = new Buyer();
    $buyer->setName($orderData['name']);
    $buyer->setEmail($orderData['email']);
    $buyer->setId($orderData['user_id']);
    $buyer->setPhone($orderData['phone']);
    $buyer->setIp($orderData['ip']);
    $order->setBuyer($buyer);

    $deliveryData = $this->daoOrder->getOrderDeliveryByAttributes(['order_id' => $orderData['id']]);
    $delivery = new Delivery();
    $delivery->setTypeId($deliveryData['delivery_type_id']);
    $delivery->setAddress($deliveryData['address']);
    $delivery->setSum($deliveryData['delivery_price']);
    $order->setDelivery($delivery);

    foreach($this->getProducts($orderId) as $product)
    {
      $order->addProduct($product);
    }

    return $order;
  }

  public function createOrder(IOrder $order)
  {
    $orderData = $this->getOrderData($order);
    $orderId = $this->daoOrder->insertOrder($orderData);
    $order->setId($orderId);

    if( $delivery = $order->getDelivery() )
    {
      $this->daoOrder->insertDelivery($this->getOrderDelivery($order));
    }

    foreach($order->getProducts() as $product)
    {
      $productId = $this->daoOrder->insertOrderProduct($this->getOrderProductData($product, $order));
      $product->setId($productId);
      $this->daoOrder->insertOrderProductHistory($this->getOrderProductHistoryData($product));
    }

    return $order;
  }

  public function updateOrder(IOrder $order)
  {
    $oldOrder = $this->getOrderById($order->getId());

    $orderData = $this->getOrderData($order);
    $this->daoOrder->updateOrder($orderData, $order->getId());

    if( $delivery = $order->getDelivery() )
    {
      $this->daoOrder->updateDelivery($this->getOrderDelivery($order), $order->getId());
    }

    $doNotDeleteProductIdList = [];
    foreach($order->getProducts() as $product)
    {
      if( $product->getId() )
      {
        $this->daoOrder->updateOrderProduct($this->getOrderProductData($product, $order), $product->getId());
        $this->daoOrder->updateOrderProductHistory($this->getOrderProductHistoryData($product), $product->getId());
        $doNotDeleteProductIdList[$product->getId()] = $product->getId();
      }
      else
      {
        $productId = $this->daoOrder->insertOrderProduct($this->getOrderProductData($product, $order));
        $product->setId($productId);
        $this->daoOrder->insertOrderProductHistory($this->getOrderProductHistoryData($product));
      }
    }

    foreach($oldOrder->getProducts() as $product)
    {
      if( isset($doNotDeleteProductIdList[$product->getId()]) )
        continue;

      $this->daoOrder->deleteOrderProduct($product->getId());
      $this->daoOrder->deleteOrderProductHistory($product->getId());
    }
  }

  private function getProducts($orderId)
  {
    $productsData = $this->daoOrder->getOrderProductsByAttributes(['order_id' => $orderId], false, 'id');
    $productsHistoryData = $this->daoOrder->getOrderProductHistoriesByAttributes(['order_product_id' => array_keys($productsData)], false, 'order_product_id');

    $products = [];
    foreach($productsData as $orderProductId => $item)
    {
      $product = Product::createFromArray($item);

      if( isset($productsHistoryData[$orderProductId]) )
      {
        $product->setOrderId($orderId);
        $product->setOwnerId($productsHistoryData[$orderProductId]['id']);
        $product->setType($productsHistoryData[$orderProductId]['type']);
        $product->setUrl($productsHistoryData[$orderProductId]['url']);
        $product->setImage($productsHistoryData[$orderProductId]['img']);
        $product->setArticul($productsHistoryData[$orderProductId]['articul']);

        $otherData = json_decode($productsHistoryData[$orderProductId]['other_json'], true);

        if( $productGuid = \Arr::get($otherData, 'productSyncId') )
          $product->setProductGuid($productGuid);

        if( $offerGuid = \Arr::get($otherData, 'offerSyncId') )
          $product->setOfferGuid($offerGuid);
      }

      $products[$orderProductId] = $product;
    }

    return $products;
  }

  private function getOrderData(IOrder $order)
  {
    $orderData = [
      'external_id' => $order->getExternalId(),
      'sum' => $order->getSum(),
      'date_create' => $order->getCreatedAt()->format('Y-m-d H:i:s'),
      'comment' => $order->getComment(),
      'order_comment' => $order->getManagerComment(),
    ];

    if( $status = $order->getStatus() )
    {
      $orderData['status_id'] = $status->getId();
      $orderData['status_export'] = $status->getStatusExport();
      $orderData['status_for_user'] = $status->getStatusForUser();
      $orderData['deleted'] = (int)$status->isDeleted();
    }

    if( $buyer = $order->getBuyer() )
    {
      $orderData['name'] = $buyer->getName();
      $orderData['email'] = $buyer->getEmail();
      $orderData['phone'] = $buyer->getPhone();
      $orderData['ip'] = $buyer->getIp();
    }

    return $orderData;
  }

  private function getOrderDelivery(IOrder $order)
  {
    return [
      'order_id' => $order->getId(),
      'delivery_type_id' => $order->getDelivery()->getTypeId(),
      'delivery_price' => $order->getDelivery()->getSum(),
      'address' => $order->getDelivery()->getAddress(),
    ];
  }

  private function getOrderProductData(IProduct $product, IOrder $order)
  {
    return [
      'order_id' => $order->getId(),
      'name' => $product->getName(),
      'price' => $product->getPrice(),
      'count' => $product->getCount(),
      'sum' => $product->getSum()
    ];
  }

  private function getOrderProductHistoryData(IProduct $product)
  {
    $productHistoryData = [
      'order_product_id' => $product->getId(),
      'id' => $product->getOwnerId(),
      'type' => $product->getType(),
      'url' => $product->getUrl(),
      'img' => $product->getImage(),
      'articul' => $product->getArticul(),
    ];

    $otherData = [];
    if( $productGuid = $product->getProductGuid() )
      $otherData['productSyncId'] = $productGuid;
    if( $offerGuid = $product->getOfferGuid() )
      $otherData['offerSyncId'] = $offerGuid;

    $productHistoryData['other_json'] = json_encode($otherData);

    return $productHistoryData;
  }
}