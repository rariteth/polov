<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\repository;

use argilla\order\entity\Order;
use argilla\order\domains\Buyer;
use argilla\order\domains\Delivery;
use argilla\order\entity\Payment;
use argilla\order\domains\Product;
use argilla\order\domains\ProductItem;
use argilla\order\domains\Status;
use argilla\order\interfaces\IOrderRepository;
use argilla\order\mapper\OrderDataMapper;

use Yii, EventManager;
use DaoOrder, CurrentTransaction;

Yii::import('frontend.share.components.CurrentTransaction');
Yii::import('frontend.share.components.dao.DaoOrder');

class OrderRepository implements IOrderRepository
{
  protected $mapper;

  /** @var DaoOrder */
  private $daoOrder;

  /**
   * @var \CurrentTransaction
   */
  private $transaction;

  /**
   * @var \ManyRecordInserter
   */
  private $productItemInsertor;

  public function __construct()
  {
    $this->daoOrder = new DaoOrder();
    $this->mapper = new OrderDataMapper();
    $this->transaction = new CurrentTransaction();
    $this->productItemInsertor = $this->daoOrder->createProductItemIterator();
  }

  public function isSetOrder($orderId)
  {
    return $this->daoOrder->getOrder(['id' => $orderId], true) ? true : false;
  }

    /**
     * @param \CDbCriteria|array $criteria
     * @return \argilla\order\domains\Order
     */
    public function getOrder($criteria)
    {
        $orderData = $this->daoOrder->getOrder($criteria, false);
        return $this->buildOrder($orderData);
    }

    /**
     * @param \CDbCriteria|array $criteria
     * @return \argilla\order\domains\Order[]
     */
    public function getOrderList($criteria)
    {
        $ret = [];
        foreach ($this->daoOrder->getOrderList($criteria, false) as $orderData)
        {
            $ret[] = $this->buildOrder($orderData);
        }

        return array_filter($ret);
    }

    /**
     * @param \CDbCriteria|array $criteria
     * @return int
     */
    public function getOrdersCount($criteria)
    {
        return $this->daoOrder->getOrdersCount($criteria);
    }

  /**
   * @param $orderId
   *
   * @return \argilla\order\domains\Order|Order
   */
  public function getOrderById($orderId)
  {
    return $this->getOrder(['id' => $orderId]);
  }

  /**
   * @param $guid
   *
   * @return \argilla\order\domains\Order|Order
   */
  public function getOrderByExternalId($guid)
  {
    return $this->getOrder(['external_id' => $guid]);
  }

    /**
     * @param int|int[] $userId = null
     * @param bool $emptyExternalId = false - учитывать заказы, у которых пустой external_id
     * @param \CDbCriteria|array $criteria - дополнительные настройки выборки, может быть массив для new CDbCriteria($criteria)
     * @return \argilla\order\domains\Order[]
     */
  public function getOrdersOfUser($userId = null, $emptyExternalId = false, $criteria = null)
  {
      $user = Yii::app()->user;
      if (null === $userId && !$user->isGuest)
          $userId = Yii::app()->user->id;

      if (empty($userId))
          return [];

      if (is_array($criteria))
          $criteria = new \CDbCriteria($criteria);

      if (!($criteria instanceof \CDbCriteria))
        $criteria = new \CDbCriteria();

      $criteria->compare('user_id', $userId);

      if (!$emptyExternalId)
      {
          $criteria->addNotInCondition('external_id', [null]);
          $criteria->addNotInCondition('external_id', ['']);
      }

      return $this->getOrderList($criteria);
  }

    /**
     * @param int|int[] $userId = null
     * @param bool $emptyExternalId = false - учитывать заказы, у которых пустой external_id
     * @param \CDbCriteria|array $criteria - дополнительные настройки выборки, может быть массив для new CDbCriteria($criteria)
     * @return int
     */
  public function getOrdersCountOfUser($userId = null, $emptyExternalId = false, $criteria = null)
  {
      $user = Yii::app()->user;
      if (null === $userId && !$user->isGuest)
          $userId = Yii::app()->user->id;

      if (empty($userId))
          return 0;

      if (is_array($criteria))
          $criteria = new \CDbCriteria($criteria);

      if (!($criteria instanceof \CDbCriteria))
          $criteria = new \CDbCriteria();

      $criteria->compare('user_id', $userId);

      if (!$emptyExternalId)
      {
          $criteria->addNotInCondition('external_id', [null]);
          $criteria->addNotInCondition('external_id', ['']);
      }

      return $this->getOrdersCount($criteria);
  }

  /**
   * @param Order $order
   *
   * @return \argilla\order\domains\Order|Order
   * @throws \CDbException
   */
  public function createOrder(Order $order)
  {
    $this->transaction->beginTransaction();

    Yii::app()->eventManager->trigger(EventManager::ORDER_BEFORE_CREATE, $order);

    $orderId = $this->daoOrder->insertOrder($this->mapper->getOrderValues($order));
    $order->setId($orderId);

    $this->createDelivery($order);
    $this->createPayment($order);
    $this->createProducts($order);

    $this->transaction->commitTransaction();

    return $order;
  }

  public function updateOrder(Order $order)
  {
    $this->transaction->beginTransaction();

    $oldOrder = $this->getOrderById($order->getId());
    $this->daoOrder->updateOrder($this->mapper->getOrderValues($order), $order->getId());

    $this->updateDelivery($order);
    $this->updateProducts($order, $oldOrder);

    $this->transaction->commitTransaction();
  }

  protected function createDelivery(Order $order)
  {
    if( $order->getDelivery()->isEmpty() )
      return;

    $deliveryData = $this->mapper->getDeliveryValues($order->getDelivery());
    $deliveryData['order_id'] = $order->getId();
    $this->daoOrder->insertDelivery($deliveryData);
  }

  protected function createPayment(Order $order)
  {
    if( $order->getPayment()->isEmpty() )
      return;

    $paymentData = $this->mapper->getPaymentValues($order->getPayment());
    $paymentData['order_id'] = $order->getId();
    $this->daoOrder->insertPayment($paymentData);
  }

  protected function createProducts(Order $order)
  {
    foreach($order->getProducts() as $product)
    {
      $this->createProduct($order, $product);
    }
  }

  protected function createProduct(Order $order, Product $product)
  {
    $productData = $this->mapper->getProductValues($product);
    $productData['order_id'] = $order->getId();

    $productId = $this->daoOrder->insertOrderProduct($productData);
    $product->setId($productId);
    $this->daoOrder->insertOrderProductHistory($this->mapper->getProductHistoryValues($product));

    $this->createProductItems($product);
  }

  protected function createProductItems(Product $product)
  {
    if( $items = $product->items()->getItems(true) )
    {
      foreach($items as $item)
      {
        $productItemData = $this->mapper->getProductItemValue($item);
        $productItemData['order_product_id'] = $product->getId();
        $this->productItemInsertor->addAttributes($productItemData);
      }

      $this->productItemInsertor->save(true);
    }
  }

  protected function updateDelivery(Order $order)
  {
    if( $delivery = $order->getDelivery() )
    {
      $this->daoOrder->updateDelivery($this->mapper->getDeliveryValues($order->getDelivery()), $order->getId());
    }
  }

  protected function updateProducts(Order $order, Order $oldOrder)
  {
    $doNotDeleteProductIdList = [];
    foreach($order->getProducts() as $product)
    {
      if( $product->getId() )
      {
        $this->daoOrder->updateOrderProduct($this->mapper->getProductValues($product), $product->getId());
        $this->daoOrder->updateOrderProductHistory($this->mapper->getProductHistoryValues($product), $product->getId());
        $doNotDeleteProductIdList[$product->getId()] = $product->getId();
      }
      else
      {
        $this->createProduct($order, $product);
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

  protected function updateProductItems(Product $product)
  {
   $this->daoOrder->deleteProductItems(['order_product_id' => $product->getId()]);
   $this->createProductItems($product);
  }

  private function getProducts($orderId)
  {
    $productsData = $this->daoOrder->getOrderProducts(['order_id' => $orderId], false, 'id');
    $productsHistoryData = $this->daoOrder->getOrderProductHistories(['order_product_id' => array_keys($productsData)], false, 'order_product_id');

    /**
     * @var Product[] $products
     */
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
        $product->setGuid($productsHistoryData[$orderProductId]['external_id']);
      }

      $products[$orderProductId] = $product;
    }

    $productItemsDataList = $this->getProductItems(array_keys($products));

    foreach($productItemsDataList as $productId => $productItemData)
    {
      foreach($productItemData as $item)
      {
        $productItem = ProductItem::createFromArray($item);
        $products[$productId]->items()->addItem($productItem);
      }
    }

    return $products;
  }

  private function getProductItems($productIdList)
  {
    return $this->daoOrder->getOrderProductItems(['order_product_id' => $productIdList], false, 'order_product_id');
  }

  /**
   * @param array $orderData
   * @return \argilla\order\domains\Order
   */
  protected function buildOrder($orderData)
  {
    if (!$orderData)
        return null;

    $order = new \argilla\order\domains\Order();
    $order->setId($orderData['id']);
    $order->setOperatorId($orderData['operator_id']);
    $order->setExternalId($orderData['external_id']);

    $order->setType($orderData['type']);
    $order->setSum($orderData['sum']);
    $order->setCreatedAt(\DateTime::createFromFormat('Y-m-d H:i:s', $orderData['date_create']));
    $order->setManagerComment($orderData['order_comment']);
    $order->setComment($orderData['comment']);
    $order->setCustomFields(json_decode($orderData['custom_fields'], true));

    $guid = $order->getCustomField('main_manager_guid');
    if ($guid)
    {
        $user = \User::model()->findByAttributes(['external_id' => $guid, 'manager' => 1]);
        $order->setManager($user);
    }

    $guid = $order->getCustomField('second_manager_guid');
    if ($guid)
    {
        $user = \User::model()->findByAttributes(['external_id' => $guid, 'manager' => 1]);
        $order->setSecondManager($user);
    }

    $statuses = $this->daoOrder->getOrderStatuses([], false, 'id');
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

    $delivery = new Delivery();
    if( $deliveryData = $this->daoOrder->getOrderDelivery(['order_id' => $orderData['id']]) )
    {
      $delivery->setTypeId($deliveryData['delivery_type_id']);
      $delivery->setAddress($deliveryData['address']);
      $delivery->setPrice($deliveryData['delivery_price']);
      $delivery->setDistance($deliveryData['distance']);

      if( !empty($deliveryData['delivery_type_id']) ) // Если выбрана доставка
      {
        $deliveryTypeData = $this->daoOrder->getOrderDeliveryTypes([], false, 'id');
        $delivery->setName($deliveryTypeData[$deliveryData['delivery_type_id']]['name']);
      }
    }
    $order->setDelivery($delivery);

    $payment = new Payment();
    if( $paymentData = $this->daoOrder->getOrderPayment(['order_id' => $orderData['id']]) )
    {
      if( !empty($paymentData['payment_type_id']) )
      {
        $payment->setTypeId($paymentData['payment_type_id']);
        $paymentTypesData = $this->daoOrder->getOrderPaymentTypes([], false, 'id');
        $payment->setName($paymentTypesData[$paymentData['payment_type_id']]['name']);
      }
    }

    $order->setPayment($payment);

    foreach($this->getProducts($order->getId()) as $product)
    {
      $order->addProduct($product);
    }

    return $order;
  }
}