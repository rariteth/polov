<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\order\repository;

use argilla\order\interfaces\IOrderDelivery;
use argilla\order\entity\Order;
use argilla\order\interfaces\IOrderRepository;
use argilla\order\entity\Payment;
use argilla\order\entity\Product;
use argilla\order\mapper\OrderDataMapper;

class OrderCommandRepository implements IOrderRepository
{
  /** @var  OrderDataMapper */
  private $mapper;

  public function __construct($mapper)
  {
    $this->mapper = $mapper;
  }

  /**
   * @param Order $order
   *
   * @return Order
   * @throws \CDbException
   */
  public function createOrder(Order $order)
  {
    $id = $this->create('{{order}}', $this->mapper->getOrderValues($order));
    $order->setId($id);
    if($order->getDelivery())
    {
      $this->createDelivery($order->getDelivery(), $id);
    }
    foreach($order->getProducts() as $product)
    {
      $productId = $this->createProduct($product, $id);
      $this->createProductHistory($product, $productId);
    }
    if($order->getPayment())
    {
      $this->createPayment($order->getPayment(), $id);
    }
    return $order;
  }

  /**
   * @param Order $order
   *
   * @return Order
   * @throws \CDbException
   */
  public function updateOrder(Order $order)
  {
    $oldOrder = $this->getOrderById($order->getId());
    $this->update('{{order}}', $this->mapper->getOrderValues($order), 'id = :id', [':id' => $order->getId()]);
    if($delivery = $order->getDelivery())
      $this->update('{{order_delivery}}', $this->mapper->getDeliveryValues($delivery), 'order_id = :id', [':id' => $order->getId()]);

    return $order;
  }

  public function createDelivery(IOrderDelivery $delivery, $orderId)
  {
    $data = array_merge($this->mapper->getDeliveryValues($delivery), ['order_id' => $orderId]);
    return $this->create('{{order_delivery}}', $data);
  }

  public function createPayment(Payment $payment, $orderId)
  {
    $data = array_merge($this->mapper->getPaymentValues($payment), ['order_id' => $orderId]);
    return $this->create('{{order_payment}}', $data);
  }

  public function updatePayment(Payment $payment)
  {
    $data = $this->mapper->getPaymentValues($payment);
    $this->update('{{order_payment}}', $data, 'id = :id', [':id' => $payment->getId()]);
  }

  public function createProduct(Product $product, $orderId)
  {
    $data = array_merge($this->mapper->getProductValues($product), ['order_id' => $orderId]);
    return $this->create('{{order_product}}', $data);
  }

  public function updateProduct(Product $product)
  {
    $data = $this->mapper->getProductValues($product);
    return $this->update('{{order_product}}', $data, 'id = :id', [':id' => $product->getId()]);
  }

  public function createProductHistory(Product $product, $productId)
  {
    $data = array_merge($this->mapper->getProductHistoryValues($product), ['order_product_id' => $productId]);
    return $this->create('{{order_product_history}}', $data);
  }

  public function updateProductHistory(Product $product)
  {
    $data = $this->mapper->getProductHistoryValues($product);
    return $this->update('{{order_product_history', $data, "order_product_id = :id", [':id' => $product->getId()]);
  }

  public function getOrderById($orderId)
  {
    return $this->getOrderByCondition('id = :id', [':id' => $orderId]);
  }

  public function getProductsForOrder($orderId)
  {
    $criteria = new \CDbCriteria([
      'select' => 't.id, t.order_id as orderId, t.name, t.price, t.count, t.discount, t.sum, h.id as ownerId, h.type, h.url, h.img, h.articul, h.external_id AS guid',
      'join' => 'LEFT JOIN {{order_product_history}} AS h ON h.order_product_id = t.id',
      'condition' => 't.order_id = :order',
      'params' => [':order' => $orderId],
    ]);
    $items = $this->findAll('{{order_product}}', $criteria, $criteria->params);
    $products = [];
    foreach($items as $item)
      $products[] = $this->mapper->getProduct($item);
    return $products;
  }

  public function getOrderByCondition($condition, $params = [])
  {
    $orderData = $this->find('{{order}}', $condition, $params);
    if(!$orderData)
      return false;

    $order = $this->mapper->getOrderObject($orderData);

    $buyer = $this->mapper->getBuyer($orderData);
    $order->setBuyer($buyer);

    $statusData = $this->find('{{order_status}}', 'id = :id', [':id' => $orderData['status_id']]);
    $statusData = array_merge($statusData, [
      'status_export' => $orderData['status_export'],
      'status_for_user' => $orderData['status_for_user'],
      'deleted' => $orderData['deleted'],
    ]);
    $status = $this->mapper->getStatus($statusData);
    $order->setStatus($status);

    $products = $this->getProductsForOrder($orderData['id']);
    $order->setProducts($products);
    return $order;
  }

  /**
   * @param $table
   * @param $data
   *
   * @return integer|null
   * @throws \CDbException
   */
  protected function create($table, $data)
  {
    $command = $this->getCommand();
    $inserted = $command->createInsertCommand($table, $data)->execute();
    if(!$inserted)
      return null;

    $lastInsertId = $command->getLastInsertID($table);
    return $lastInsertId;
  }

  /**
   * @param $table
   * @param $condition
   * @param array $params
   *
   * @return array|false
   */
  protected function find($table, $condition, $params = [])
  {
    $command = $this->getCommand();
    $criteria = $command->createCriteria($condition, $params);
    $result = $command->createFindCommand($table, $criteria)->queryRow(true, $criteria->params);
    return $result;
  }

  /**
   * @param $table
   * @param $condition
   * @param $params
   *
   * @return array
   */
  protected function findAll($table, $condition = null, $params = [])
  {
    $command = $this->getCommand();
    $criteria = $command->createCriteria($condition, $params);
    $result = $command->createFindCommand($table, $criteria)->queryAll(true, $criteria->params);
    return $result;
  }

  /**
   * @param $table
   * @param $data
   * @param $condition
   * @param $params
   *
   * @return int
   * @throws \CDbException
   */
  protected function update($table, $data, $condition = null, $params = [])
  {
    $command = $this->getCommand();
    $criteria = $command->createCriteria($condition, $params);
    return $command->createUpdateCommand($table, $data, $criteria)->execute();
  }

  /**
   * @param $table
   * @param $condition
   * @param $params
   *
   * @return \CDbCommand
   */
  protected function delete($table, $condition, $params = [])
  {
    $command = $this->getCommand();
    $criteria = $command->createCriteria($condition, $params);
    return $command->createDeleteCommand($table, $criteria)->execute();
  }

  /**
   * @param $sql
   * @param array $params
   *
   * @return int
   * @throws \CDbException
   */
  public function execute($sql, $params = [])
  {
    return $this->getCommand()->createSqlCommand($sql, $params)->execute();
  }

  protected function getCommand()
  {
    return \Yii::app()->getDb()->getCommandBuilder();
  }

  public function isSetOrder($orderId)
  {
    // TODO: Implement isSetOrder() method.
  }
}