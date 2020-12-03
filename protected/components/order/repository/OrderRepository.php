<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\order\repository;

use argilla\core\db\dbConnectionBridge\YiiDbConnection;
use argilla\modules\paymentSystem\dataMapper\PaymentSystemDataMapper;
use argilla\modules\paymentSystem\repository\MerchantRepository;
use argilla\modules\remainder\RemainderConfig;
use argilla\modules\remainder\RemainderModule;
use argilla\order\entity\Order;
use argilla\order\entity\Buyer;
use argilla\order\entity\Delivery;
use argilla\order\entity\Payment;
use argilla\order\entity\Product;
use argilla\order\entity\ProductItem;
use argilla\order\entity\Status;
use argilla\order\interfaces\IOrderRepository;
use argilla\order\mapper\OrderDataMapper;

use Yii, EventManager;
use DaoOrder, CurrentTransaction;
use Arr;

Yii::import('frontend.share.components.CurrentTransaction');
Yii::import('frontend.share.components.dao.DaoOrder');
Yii::import('share.helpers.Arr');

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
   *
   * @return \argilla\order\entity\Order
   */
  public function getOrder($criteria)
  {
    $orderData = $this->daoOrder->getOrder($criteria, false);

    return $this->buildOrder($orderData);
  }

  /**
   * @param \CDbCriteria|array $criteria
   *
   * @return \argilla\order\entity\Order[]
   */
  public function getOrderList($criteria)
  {
    $ret = [];
    foreach($this->daoOrder->getOrderList($criteria, false) as $orderData)
    {
      $ret[] = $this->buildOrder($orderData);
    }

    return array_filter($ret);
  }

  /**
   * @param \CDbCriteria|array $criteria
   *
   * @return int
   */
  public function getOrdersCount($criteria)
  {
    return $this->daoOrder->getOrdersCount($criteria);
  }

  /**
   * @param $orderId
   *
   * @return \argilla\order\entity\Order|Order
   */
  public function getOrderById($orderId)
  {
    return $this->getOrder(['id' => $orderId]);
  }

  /**
   * @param $guid
   *
   * @return \argilla\order\entity\Order|Order
   */
  public function getOrderByExternalId($guid)
  {
    return $this->getOrder(['external_id' => $guid]);
  }

  /**
   * @param $retailCrmId
   *
   * @return Order|null
   */
  public function getOrderByRetailCrmId($retailCrmId)
  {
    return $this->getOrder(['retail_crm_id' => $retailCrmId]);
  }

  /**
   * @param Order $order
   *
   * @return \argilla\order\entity\Order|Order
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
    $this->updatePayment($order->getPayment());

    $this->transaction->commitTransaction();
  }

  public function updatePayment(Payment $payment)
  {
    if( empty($payment->getOrderId()) ) // если занчение пустрое, то выберутся все данные
      return;
    $this->transaction->beginTransaction();

    $paymentData = $this->mapper->getPaymentValues($payment);
    $this->daoOrder->updatePayment($paymentData, ['order_id' => $payment->getOrderId()]);

    $this->transaction->commitTransaction();
  }

  /**
   * @param $orderId
   *
   * @return \argilla\order\entity\Payment|null
   */
  private function getPayment($orderId, Order $order)
  {
    if( !($paymentData = $this->daoOrder->getOrderPayment(['order_id' => $orderId])) )
      return null;

    $payment = new \argilla\order\entity\Payment();
    if( !empty($paymentData['payment_type_id']) )
    {
      $paymentTypesData = $this->daoOrder->getOrderPaymentTypes([], false, 'id');
      $paymentType = Arr::get($paymentTypesData, $paymentData['payment_type_id']);
      $payment->setRetailCrmCode($paymentType['retailcrm_code']);
      $payment->setName($paymentType['name']);
      $payment->setTypeId($paymentData['payment_type_id']);
      $payment->setId($paymentData['id']);
      $payment->setDetails(empty($paymentData['details']) ? [] : json_decode($paymentData['details'], true));
/*      $payment->setSystem($paymentData['system_id']);
      $payment->setStatus($paymentData['status']);
      $payment->setPaymentId($paymentData['payment_id']);
      $payment->setAmount($paymentData['amount']);
      $payment->setOrderId($paymentData['order_id']);
      $payment->setPaidAt($paymentData['paid_at'] !== '0000-00-00 00:00:00' ? \DateTime::createFromFormat('Y-m-d H:i:s', $paymentData['paid_at']) : null);
      $payment->setComment($paymentData['comment']);

      if( !empty($paymentData['merchant_id']) && !empty($paymentData['system_payment_type_id']) )
      {
        $paymentSystemDataMapper = new PaymentSystemDataMapper(new YiiDbConnection(RemainderConfig::getInstance()->getDbConnection()));
        $paymentSystem = $paymentSystemDataMapper->getByMerchantIdAndPaymentSystemTypeId($paymentData['merchant_id'], $paymentData['system_payment_type_id']);
        $payment->setPaymentSystem($paymentSystem, $order);
      }*/
    }

    return $payment;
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

    $order->getPayment()->setOrderId($order->getId());
    $paymentData = $this->mapper->getPaymentValues($order->getPayment());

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
      $product->setPropertiesFromJson($item['properties']);

      if( isset($productsHistoryData[$orderProductId]) )
      {
        $product->setOrderId($orderId);
        $product->setOwnerId($productsHistoryData[$orderProductId]['id']);
        $product->setType($productsHistoryData[$orderProductId]['type']);
        $product->setUrl($productsHistoryData[$orderProductId]['url']);
        $product->setImage($productsHistoryData[$orderProductId]['img']);
        $product->setArticul($productsHistoryData[$orderProductId]['articul']);
        $product->setGuid($productsHistoryData[$orderProductId]['external_id']);
        $product->setProductId($productsHistoryData[$orderProductId]['product_id']);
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

    $this->setUnits($products, $productsData);

    return $products;
  }

  private function getProductItems($productIdList)
  {
    return $this->daoOrder->getOrderProductItems(['order_product_id' => $productIdList], false, 'order_product_id');
  }

  /**
   * @param array $orderData
   *
   * @return \argilla\order\entity\Order
   */
  protected function buildOrder($orderData)
  {
    if( !$orderData )
      return null;

    $order = new \argilla\order\entity\Order();
    $order->setId($orderData['id']);
    $order->setExternalId($orderData['external_id']);
    $order->setRetailCrmId($orderData['retail_crm_id']);
    $order->setType($orderData['type']);
    $order->setSum($orderData['sum']);
    $order->setCreatedAt(\DateTime::createFromFormat('Y-m-d H:i:s', $orderData['date_create']));
    $order->setManagerComment($orderData['order_comment']);
    $order->setComment($orderData['comment']);
    $order->setCustomFields(json_decode($orderData['custom_fields'], true));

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
      $delivery->setPickpointId($deliveryData['pickpoint_id']);

      if( !empty($deliveryData['delivery_type_id']) ) // Если выбрана доставка
      {
        $deliveryTypeData = $this->daoOrder->getOrderDeliveryTypes([], false, 'id');
        $delivery->setName($deliveryTypeData[$deliveryData['delivery_type_id']]['name']);
        $delivery->setRetailCrmCode($deliveryTypeData[$deliveryData['delivery_type_id']]['retailcrm_code']);
      }
    }
    $order->setDelivery($delivery);

    if( !($payment = $this->getPayment($orderData['id'], $order)) )
      $payment = new \argilla\order\entity\Payment();

    $order->setPayment($payment);

    foreach($this->getProducts($order->getId()) as $product)
    {
      $order->addProduct($product);
    }

    return $order;
  }

  /**
   * @param Product[] $products
   * @param array $productsData
   *
   * @throws \Exception
   */
  protected function setUnits(array $products)
  {
    $daoUnits = new \DaoCommon('{{product_unit}}');
    $units = Arr::indexBy($daoUnits->getAll(), 'id');

    array_walk($products, function (Product $product) use($units) {
       if( $unitId = $product->getProperty('unitId'))
       {
         if($unitData = Arr::get($units, $unitId))
         {
           $product->getUnit()->setId($unitData['id']);
           $product->getUnit()->setName($unitData['name']);
           $product->getUnit()->setRetailCrmCode($unitData['retailcrm_code']);
         }
       }
    });
  }
}