<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\set;

use argilla\order\domains\Order;
use argilla\order\domains\Product;
use argilla\order\domains\ProductItem;
use argilla\order\interfaces\IProduct;
use Yii, DaoProduct, DaoAssociation, Arr, CDbCriteria, PriceHelper;

Yii::import('frontend.share.components.dao.DaoProduct');
Yii::import('frontend.share.components.dao.DaoAssociation');

class SetManager
{
  private $daoProduct;

  private $daoAssociation;

  public function __construct()
  {
    $this->daoProduct = new DaoProduct();
    $this->daoAssociation = new DaoAssociation();
  }

  public function fillOrder(Order $order)
  {
    $products = [];
    foreach($order->getProducts() as $product)
    {
      $this->setProducts($product, $products);
    }

    $order->setProducts($products);
    $order->calcSum();
  }

  public function getSetList($productId)
  {
    $data = Arr::indexBy($this->daoAssociation->getAssociationsByAttributes([
      'src' => 'BProduct',
      'src_id' => $productId,
      'dst' => 'BProduct'
    ]), 'dst_id');

    $idList = array_keys($data);

    return $this->daoProduct->getProductsByAttributes(['id' => $idList]);
  }

  /** Проше обработать пачкой, а обновление для одной еденице пока не делать */
  public function refreshAll()
  {
    $criteria = new CDbCriteria();
    $criteria->condition = '`set` = 1';

    $products = $this->daoProduct->getProductsByCriteria($criteria);
    foreach($products as $parent)
    {
      $totalPrice = 0;
      $totalPriceOld = 0;

      $setList = $this->getSetList($parent['id']);
      foreach($setList as $set)
      {
        $price = intval($set['price']);
        $priceOld = intval($set['price_old']) === 0 ? $price : intval($set['price_old']);

        $totalPrice += $price;
        $totalPriceOld += $priceOld;
      }

      if( $totalPriceOld >= $totalPrice )
        $totalPriceOld = 0;

      if( intval($parent['price']) !== $totalPrice || intval($parent['price_old']) !== $totalPriceOld )
      {
        $this->daoProduct->updateProduct(['price' => $totalPrice, 'price_old' => $totalPriceOld], $parent['id']);
      }
    }
  }

  private function setProducts(IProduct $parentProduct, &$products)
  {
    if( !$parentProduct->items()->getItemByType('set') )
    {
      $products[] = $parentProduct;
    }
    else
    {
      $setParentList = $this->getSetList($parentProduct->getOwnerId());

      $percent = 0;
      if( $discount = $parentProduct->getDiscount() )
      {
        $percent = PriceHelper::findPercent($discount, $parentProduct->getPrice() + $discount);
      }

      foreach($setParentList as $parentId => $set)
      {
        $product = new Product();
        $product->setName($set['name']);

        $price = $set['price'];
        if( $percent )
        {
          $discount = PriceHelper::calcPercent($price, $percent);
          $price = $price - $discount;
          $product->setDiscount($discount);
        }

        $product->setPrice($price);
        $product->setOrderId($parentProduct->getOrderId());
        $product->setCount($parentProduct->getCount());
        $product->setSum($parentProduct->getCount() * intval($price));

        $product->setOwnerId($set['id']);
        $product->setType('Product');
        $product->setUrl(Yii::app()->createUrl('product/one', ['url' => $set['url']]));
        $product->setArticul($set['articul']);

        $item = new ProductItem();
        $item->setName('В составе сета');
        $item->setValue($parentProduct->getOwnerId());
        $item->setType('set');
        $product->items()->addItem($item);

/*        $item = new ProductItem();
        $item->setName('Код на сайте');
        $item->setType('code');
        $item->setValue($set['id']);
        $product->items()->addItem($item);*/
        //$image = $element->getImage();
        //$product->setImage($image ? $image->pre : '');

        $products[] = $product;
      }
    }
  }
}