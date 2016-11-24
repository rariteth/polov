<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\order\factory;

use argilla\ext\order\domains\Order;
use argilla\ext\order\interfaces\IBuyer;
use argilla\ext\order\interfaces\IDelivery;
use argilla\ext\order\interfaces\IOrder;

use argilla\ext\order\domains\Product;
use argilla\ext\order\domains\ProductItem;
use argilla\ext\order\interfaces\IPayment;

class BasketOrderFactory
{
  public function create(\Order $orderModel = null, \OrderDelivery $orderDelivery = null, \OrderPayment $orderPayment = null, \FBasket $basket)
  {
    $order = new Order();

    if( isset($orderModel) )
    {
      $this->setOrderData($order, $orderModel);
      $this->setBayer($order->getBuyer(), $orderModel);
    }

    if( isset($orderDelivery) )
      $this->setDelivery($order->getDelivery(), $orderDelivery);

    if( isset($orderPayment) )
      $this->setPayment($order->getPayment(), $orderPayment);

    if( isset($basket) )
      $this->setProducts($order, $basket);

    return $order;
  }

  public function setOrderData(IOrder $order, \Order $model)
  {
    $order->setType($model->type);
    $order->setComment($model->comment);
  }

  public function setBayer(IBuyer $buyer, \Order $model)
  {
    $buyer->setName($model->name);
    $buyer->setPhone($model->phone);
    $buyer->setEmail($model->email);
    $buyer->setIp(ip2long(\Yii::app()->request->userHostAddress));
  }

  public function setDelivery(IDelivery $delivery, \OrderDelivery $model)
  {
    if( isset($model->deliveryType) )
    {
      $delivery->setTypeId($model->delivery_type_id);
      $delivery->setAddress($model->address);
      $delivery->setSum($model->deliveryType->price);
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

  public function setProducts(IOrder $order, \FBasket $basket)
  {
    /**
     * @var \Product $element
     */
    foreach($basket as $element)
    {
      $product = new Product();
      $product->setName($element->getName());
      $product->setPrice($element->getPrice());
      $product->setDiscount($this->getDiscountPrice($element));
      $product->setCount($element->collectionAmount);
      $product->setSum($element->getSumTotal());

      $product->setProductId($element->id);
      $product->setType(get_class($element));
      $product->setUrl($element->getUrl());
      $product->setArticul($element->articul);
      $product->setGuid($element->getGetExternalId());

      $productModel = $element instanceof \ProductOffer ? $element->product : $element;

      if( isset($productModel->partition))
        $product->setPartitionId($productModel->partition->id);

      $image = $element->getImage();
      $product->setImage($image ? $image->pre : '');

      $this->setItems($product, $element->collectionItems);
      $this->setItems($product, $element->innerCollectionItems());

      $order->addProduct($product);
    }
  }

  /**
   * @param Product $product
   * @param array $items
   */
  private function setItems(Product &$product, $items)
  {
    if( empty($items) )
      return;

    foreach($items as $item)
    {
      if( $item instanceof \FCollection )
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
    if( empty($item) || !($item->asa('collectionElement') instanceof \FCollectionElementBehavior) )
      return;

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

    $product->addItem($productItem);
  }

  private function getDiscountPrice($element)
  {
    $discountPrice = 0;
    try
    {
      $discountPrice = $element->getRealDiscountPrice();
    }
    catch(Exception $e)
    {
    }

    return $discountPrice;
  }
}