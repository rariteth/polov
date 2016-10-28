<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\order\factory;

use argilla\ext\order\interfaces\IDelivery;
use argilla\ext\order\interfaces\IOrder;

use argilla\ext\order\domains\Buyer;
use argilla\ext\order\domains\Product;
use argilla\ext\order\domains\ProductItem;

class BasketOrderFactory
{
  public function setOrderData(IOrder $order, \Order $model)
  {
    $order->setType($model->type);
    $order->setComment($model->comment);
  }

  public function setBayer(Buyer $buyer, \Order $model)
  {
    $buyer->setName($model->name);
    $buyer->setPhone($model->phone);
    $buyer->setEmail($model->email);
    $buyer->setIp(ip2long(\Yii::app()->request->userHostAddress));
  }

  public function setDelivery(IDelivery $delivery, \OrderDelivery $model)
  {
    $delivery->setTypeId($model->delivery_type_id);
    $delivery->setAddress($model->address);
    $delivery->setSum($model->deliveryType->price);
  }

  public function setProducts(IOrder $order, \FBasket $basket)
  {
    foreach($basket as $element)
    {
      $product = new Product();
      $product->setName($element->getName());
      $product->setPrice($element->getPrice());
      $product->setCount($element->collectionAmount);
      $product->setSum($element->getSumTotal());

      $product->setProductId($element->id);
      $product->setType(get_class($element));
      $product->setUrl($element->getUrl());
      $product->setArticul($element->articul);
      $product->setGuid($element->getGetExternalId());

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

    $productItem->setType($item->getOrderItemType());
    $productItem->setPk($item->getPrimaryKey());
    $productItem->setName($item->getOrderItemName());
    $productItem->setValue($item->getOrderItemValue());
    $productItem->setAmount($item->getOrderItemAmount());
    $productItem->setPrice($item->getOrderItemPrice());

    $product->addItem($productItem);
  }
}