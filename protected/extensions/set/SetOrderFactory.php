<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\set;

use argilla\order\factory\BasketOrderFactory;
use argilla\order\domains\Product;
use argilla\order\domains\ProductItem;
use argilla\order\interfaces\IOrder;
use argilla\collection\FBasket;

use Yii, ProductListFactory, PriceHelper;

class SetOrderFactory extends BasketOrderFactory
{
  /**
   * @var SetManager
   */
  protected $setManager;

  public function __construct()
  {
    $this->setManager = new SetManager();
  }

  public function setProducts(IOrder $order, FBasket $basket)
  {
    /**
     * @var \Product $element
     */
    foreach($basket->collection->getIterator() as $element)
    {
      $products = $this->getFinalProductList($element, $basket);
      foreach($products as $product)
      {
        $order->addProduct($product);
      }
    }
  }

  /**
   * @param \Product $element
   * @param FBasket $basket
   *
   * @return Product
   */
  protected function getFinalProductList($element, $basket)
  {
    $products = [];

    if( $element->set )
    {
      $productsInSet = $this->setManager->getSetIdList($element->id);
      $productList = ProductListFactory::getInstance()->createProductListByIdList($productsInSet);

      foreach($productList->getDataProvider()->getData() as $productInSet)
      {
        $product = $this->createProduct($productInSet, $basket);
        $product->setCount($element->collectionAmount);

        $item = new ProductItem();
        $item->setName('В составе сета');
        $item->setValue($element->id);
        $item->setType('set');
        $product->items()->addItem($item);

        $products[] = $product;
      }

      $discountPercent = $element->getDiscountPercent();  //$this->setManager->detectDiscount($element, $element->collectionAmount);
      $realDiscount = $element->getRealDiscountPrice();

      $this->setSetDiscount($realDiscount, $discountPercent, $products);
    }
    else
    {
      $products[] = $this->createProduct($element, $basket);
    }


    return $products;
  }

  /**
   * @param \Product $element
   * @param FBasket $basket
   *
   * @return Product
   */
  protected function createProduct($element, $basket)
  {
    $product = new Product();
    $product->setName($element->getName());

    $product->setCount($element->collectionAmount);

    $product->setPrice($element->getPriceWithDiscount());
    // сумма скидки
    $product->setDiscount($element->getRealDiscountPrice());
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

    return $product;
  }

  /**
   * @param integer $discount
   * @param integer $discountPercent
   * @param Product[] $products
   */
  public function setSetDiscount($discount, $discountPercent, &$products)
  {
    $discountBuffer = $discount;

    foreach($products as $product)
    {
      $discount = PriceHelper::calcPercent($product->getPrice(), $discountPercent);

      if( end($products) == $product ) // Для последнего товара коректирукм скидку, чтобы пазл сошелся
        $discount = $discountBuffer;

      $product->setDiscount($discount);
      $product->setPrice($product->getPrice());
      $product->setSum(($product->getPrice()  - $discount) * $product->getCount());

      $discountBuffer -= $discount;
    }
  }
}