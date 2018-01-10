<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\set;

use PriceHelper, Product;

trait PriceTraitWithSetDiscount
{
  public function getDiscountPercent()
  {
    /**
     * @var Product $product
     */
    $product = $this;
    if( $product->set )
    {
      return $this->findDiscount($product, $product->collectionAmount);
    }

    return 0;
  }

  public function hasDiscount()
  {
    $price = (int)$this->getPrice();
    $priceOld = (int)$this->getPriceOld();

    return $priceOld > $price || $this->getDiscountPercent() > 0 ? true : false;
  }

  public function getPrice()
  {
    return round(floatval($this->getAttribute('price')));
  }

  public function getPriceOld()
  {
    $priceOld = round(floatval($this->getAttribute('price_old')));
    $price = $this->getPrice();
    if($priceOld < $price || $price == 0)
      return 0;
    return (int)(($priceOld - $price) / $price * 100) >= 5 ? $priceOld : 0;
  }

  /**
   * @return float
   */
  public function getPriceWithDiscount()
  {
    $price = $this->getSetPrice();

    if( $discount = $this->getDiscountPercent() )
    {
      $price = $price - PriceHelper::calcPercent($price, $discount);
    }

    return $price;
  }

  public function getPriceOldWithDiscount()
  {
    $priceOld = $this->getPrice();
    $priceFaceOld = $this->getPriceOld();

    if( $priceFaceOld <= $priceOld )
      $priceFaceOld = 0;

    if( !($discount = $this->getDiscountPercent()) )
      return $priceFaceOld;

    if( $priceFaceOld < $priceOld )
      return $priceOld;

    return $priceFaceOld;
  }

  /**
   * @return string
   */
  public function getRealDiscountPrice()
  {
    if( $this->set )
    {
      $discount = PriceHelper::calcPercent($this->getSetPrice(), $this->getDiscountPercent());
      return $discount;
    }

    return 0;
  }

  private function findDiscount($product, $amount)
  {
    $setManager = new SetManager();

    return $setManager->detectDiscount($product, $amount);
  }

  /**
   * Для работы с сетави возвращаем старую цено - это цена без сскидки
   * @return float
   */
  private function getSetPrice()
  {
    if( $this->set )
    {
      if( !empty($this->getPriceOld()) )
        return $this->getPriceOld();
    }

    return $this->getPrice();
  }
}