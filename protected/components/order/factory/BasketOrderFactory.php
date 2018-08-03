<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\factory;

use argilla\deliveryCalculator\interfaces\IOrderDeliveryCalculator;
use \Yii;
use argilla\order\domains\Order;
use argilla\order\interfaces\IBuyer;
use argilla\order\interfaces\IOrderDelivery;
use argilla\order\interfaces\IOrder;

use argilla\order\domains\Product;
use argilla\order\domains\ProductItem;
use argilla\order\interfaces\IPayment;
use argilla\deliveryCalculator\domains\OrderDeliveryCalculator;
use argilla\collection\FBasket;
use argilla\collection\components\FCollection;

class BasketOrderFactory
{
  /**
   * @param \Order|null $orderModel
   * @param \OrderDelivery|null $orderDelivery
   * @param \OrderPayment|null $orderPayment
   * @param  FBasket $basket
   * @param IOrderDeliveryCalculator|null $deliveryCalculator
   *
   * @return Order
   */
  public function create(\Order $orderModel = null, \OrderDelivery $orderDelivery = null, \OrderPayment $orderPayment = null, FBasket $basket, IOrderDeliveryCalculator $deliveryCalculator = null)
  {
    $order = new Order();
    $order->setType(Order::TYPE_FULL);

    if( isset($orderModel) )
      $this->setOrderData($order, $orderModel);

    if( isset($orderDelivery) )
      $this->setDelivery($order->getDelivery(), $orderDelivery);

    if( isset($orderPayment) )
      $this->setPayment($order->getPayment(), $orderPayment);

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

  public function createFavoritesOrder(\Order $orderModel = null, FBasket $basket)
  {
    $order = new Order();
    $order->setType(Order::TYPE_FAVORITES);
    $this->fixTypeForNotAvailable($order, $basket);

    if( isset($orderModel) )
      $this->setOrderData($order, $orderModel);

    $this->setProducts($order, $basket);

    // берем сумму со скидкой из корзины
    $order->setSum($basket->getSumTotal());

    if( !empty(Yii::app()->user->getId()) )
    {
      $order->getBuyer()->setId(Yii::app()->user->getId());
    }
    else
    {
      $userManager = new \UserManager();
      $userId = $userManager->getUserIdForBuyer($order->getBuyer());
      $order->getBuyer()->setId($userId);
    }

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

  public function setOrderData(IOrder $order, \Order $model)
  {
    $order->setComment($model->comment);
    $this->setBayer($order->getBuyer(), $model);
  }

  public function setBayer(IBuyer $buyer, \Order $model)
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
    }
  }

  public function setPayment(IPayment $payment, \OrderPayment $model)
  {
    if( isset($model->paymentType) )
    {
      $payment->setName($model->paymentType->name);
      $payment->setTypeId($model->payment_type_id);
    }
  }

  public function setProducts(IOrder $order, FBasket $basket)
  {
    /**
     * @var \Product $element
     */
    foreach($basket->collection->getIterator() as $element)
    {
      $product = new Product();
      $product->setName($element->getName());
      $product->setPrice($element->getPriceWithDiscount());

      // сумма скидки
      $product->setDiscount($element->getRealDiscountPrice());
      $product->setCount($element->collectionAmount);
      $product->setSum($basket->sumManager->getItemSum($element));

      $product->setOwnerId($element->id);
      $product->setType(get_class($element));
      $product->setUrl($element->getUrl());
      $product->setArticul($element->getArticul());
      $product->setGuid($element->getGetExternalId());

      $productModel = $element instanceof \ProductOffer ? $element->product : $element;

      if( isset($productModel->partition) )
        $product->setPartitionId($productModel->partition->id);

      $image = $element->getImage();
      $product->setImage($image ? $image->pre : '');

      $this->setItems($product, $element->collectionItems);
      $this->setItems($product, $element->innerCollectionItems());

      $order->addProduct($product);
    }
  }

  private function calcDelivery(IOrder $order, IOrderDeliveryCalculator $deliveryCalculator = null)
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
   * @param \FActiveRecord $item
   *
   * @internal param $orderProduct
   */
  protected function addItem(Product &$product, $item)
  {
    if( empty($item) )
      return;

    if ($item instanceof \CComponent && $item->asa('collectionElement') instanceof \FCollectionElementBehavior)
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
    elseif ($item instanceof ProductItem)
    {
      $product->items()->addItem($item);
    }
    else
    {
      $productItem = new ProductItem();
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