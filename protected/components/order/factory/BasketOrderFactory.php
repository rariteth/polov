<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\order\factory;

use argilla\core\property\PropertiesListInterface;
use argilla\deliveryCalculator\interfaces\IOrderDeliveryCalculator;
use argilla\modules\remainder\models\Warehouse;
use \Yii;
use argilla\order\entity\Order;
use argilla\order\entity\Buyer;
use argilla\order\interfaces\IOrderDelivery;
use argilla\order\entity\Product;
use argilla\order\entity\ProductItem;
use argilla\order\entity\Payment;
use argilla\deliveryCalculator\domains\OrderDeliveryCalculator;
use argilla\collection\FBasket;
use argilla\collection\components\FCollection;

class BasketOrderFactory
{
  public function create(
    \Order $orderModel = null,
    \OrderDelivery $orderDelivery = null,
    \OrderPayment $orderPayment = null,
    FBasket $basket,
    IOrderDeliveryCalculator $deliveryCalculator = null,
    Warehouse $warehouse = null): Order
  {
    $order = new Order();
    $order->setType(Order::TYPE_BASKET);

    if( isset($orderModel) )
      $this->setOrderData($order, $orderModel);

    if( isset($orderDelivery) )
      $this->setDelivery($order->getDelivery(), $orderDelivery);

    if( isset($orderPayment) )
    {
      $this->setPayment($order->getPayment(), $orderPayment);
      //$this->setPaymentSystem($order, $warehouse, $orderPayment);
    }

    $this->setProducts($order, $basket);

    // берем сумму со скидкой из корзины
    $order->setSum($basket->getSumTotal());
    $this->calcDelivery($order, $deliveryCalculator);

    return $order;
  }

  /**
   * @param \Order|null $orderModel
   * @param FBasket $basket
   *
   * @return Order
   */
  public function createFastOrder(\Order $orderModel = null, FBasket $basket)
  {
    $order = new Order();
    $order->setType(Order::TYPE_FAST);
    $this->fixTypeForNotAvailable($order, $basket);

    if( isset($orderModel) )
      $this->setOrderData($order, $orderModel);

    $this->setProducts($order, $basket);

    // берем сумму со скидкой из корзины
    $order->setSum($basket->getSumTotal());

    return $order;
  }

  public function createRequestProduct(\Order $orderModel = null, FBasket $basket)
  {
    $order = new Order();
    $order->setType(Order::TYPE_REQUEST);
    $this->fixTypeForNotAvailable($order, $basket);

    if( isset($orderModel) )
      $this->setOrderData($order, $orderModel);

    $this->setProducts($order, $basket);

    // берем сумму со скидкой из корзины
    $order->setSum($basket->getSumTotal());

    return $order;
  }

  public function setOrderData(Order $order, \Order $model)
  {
    $order->setComment($model->comment);
    $this->setBayer($order->getBuyer(), $model);
  }

  public function setBayer(Buyer $buyer, \Order $model)
  {
    $buyer->setName($model->name);
    $buyer->setPhone($model->phone);
    $buyer->setEmail($model->email);

    if( isset(Yii::app()->request) )
      $buyer->setIp(ip2long(Yii::app()->request->userHostAddress));
  }

  public function setDelivery(IOrderDelivery $delivery, \OrderDelivery $model)
  {
    if( isset($model->deliveryType) )
    {
      $delivery->setTypeId($model->delivery_type_id);
      $delivery->setAddress($model->address);
      $delivery->setPrice($model->deliveryType->price);
      $delivery->setDistance($model->distance);
      $delivery->setPickpointId($model->pickpoint_id);
    }
  }

  public function setPayment(Payment $payment, \OrderPayment $model)
  {
    if( isset($model->paymentType) )
    {
      //$model->paymentType->payment_system_type_id
      //$merchantId ?

      $payment->setName($model->paymentType->name);
      $payment->setTypeId($model->payment_type_id);
    }
  }

  public function setProducts(Order $order, FBasket $basket)
  {
    /**
     * @var \Product $element
     */
    foreach($basket->collection->getIterator() as $element)
    {
      $product = $this->createProduct($element);
      $product->setSum($basket->sumManager->getItemSum($element));
      $this->setItems($product, $element->collectionItems);
      $this->setItems($product, $element->innerCollectionItems());

      $order->addProduct($product);
    }
  }

  /**
   * @param \Product|\ProductOffer $element
   *
   * @throws \CException
   * @return Product
   */
  public function createProduct($element): Product
  {
    $product = new Product();
    $product->setName($element->getName());
    $product->setPrice($element->getPriceWithoutDiscount());

    // сумма скидки
    $product->setDiscount($element->getRealDiscountPrice());
    $product->setCount($element->collectionAmount);

    $product->setOwnerId($element->id);
    $product->setType(get_class($element));
    $product->setUrl($element->getUrl());
    $product->setArticul($element->getArticul());
    $product->setGuid($element->getGetExternalId());

    $productModel = $element instanceof \ProductOffer ? $element->product : $element;

    if( isset($productModel->partition) )
      $product->setPartitionId($productModel->partition->id);

    $product->setProductId($productModel->id);
    $product->setPropertyValue('unitId', $productModel->unit);

    $image = $element->getImage();
    $product->setImage($image ? $image->pre : '');

    if( $productModel instanceof PropertiesListInterface)
    {
      foreach($productModel->getPropertiesList() as $name => $value)
      {
        $product->setPropertyValue($name, $value);
      }
    }

    return $product;
  }

  public function setPaymentSystem(Order $order, Warehouse $warehouse = null, \OrderPayment $orderPayment = null)
  {
    $payment = $order->getPayment();

    if( !$orderPayment )
      return;

    if( empty($orderPayment->paymentType->payment_system_type_id) )
      return;

    if( !$warehouse )
      return;

    if( !$merchant = $warehouse->getMerchant() )
      return;

    if( !$paymentSystem = $merchant->getPaymentSystemByTypeId($orderPayment->paymentType->payment_system_type_id) )
      return;

    $payment->setPaymentSystem($paymentSystem, $order);
  }

  private function calcDelivery(Order $order, IOrderDeliveryCalculator $deliveryCalculator = null)
  {
    if( is_null($deliveryCalculator) )
      $deliveryCalculator = new OrderDeliveryCalculator();

    $deliveryCalculator->calculateDelivery($order);
  }

  /**
   * @param Product $product
   * @param array $items
   */
  protected function setItems(Product &$product, $items)
  {
    if( empty($items) )
      return;

    foreach($items as $item)
    {
      if( $item instanceof FCollection )
      {
        foreach($item as $oneItem)
        {
          $this->addItem($product, $oneItem);
        }
      }
      else
      {
        $this->addItem($product, $item);
      }
    }
  }

  /**
   * @param Product $product
   * @param \SActiveRecord|\FCollectionElementBehavior $item
   *
   * @internal param $orderProduct
   */
  protected function addItem(Product &$product, $item)
  {
    if( empty($item) )
      return;

    if( $item instanceof \CComponent && $item->asa('collectionElement') instanceof \FCollectionElementBehavior )
    {
      $productItem = new ProductItem();

      if( $item->getOrderItemType() )
        $productItem->setType($item->getOrderItemType());

      if( $item->getPrimaryKey() )
        $productItem->setPk($item->getPrimaryKey());

      if( $item->getOrderItemName() )
        $productItem->setName($item->getOrderItemName());

      if( $item->getOrderItemValue() )
        $productItem->setValue($item->getOrderItemValue());

      if( $item->getOrderItemAmount() )
        $productItem->setAmount($item->getOrderItemAmount());

      if( $item->getOrderItemPrice() )
        $productItem->setPrice($item->getOrderItemPrice());

      $product->items()->addItem($productItem);
    }
  }

  protected function fixTypeForNotAvailable(Order $order, FBasket $basket)
  {
    /**
     * @var Product|\ProductOffer $basketElement
     */
    if( $basketElement = $basket->collection->offsetGet(0) )
    {
      if( $basketElement instanceof \ProductOffer )
        $basketElement = $basketElement->product;

      if( !$basketElement->dump )
        $order->setType(Order::TYPE_REQUEST);
    }
  }
}