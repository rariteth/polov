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
        $discountData = json_decode($product->set_discount_matrix, true);

        foreach($discountData as $item)
        {
          $from = intval($item['from']);
          $to = empty($item['to']) ? 99999999 : intval($item['to']);

          if( $product->collectionAmount >= $from and $product->collectionAmount <= $to )
            return intval($item['discount']);
        }
      }


    return 0;
  }

  public function hasDiscount()
  {
    $price = (int) $this->getPrice();
    $priceOld = (int) $this->getPriceOld();
    return $priceOld > $price ? true : false;
  }

  public function getPrice()
  {
    return round(floatval($this->getAttribute('price')));
  }

  public function getPriceOld()
  {
    return round(floatval($this->getAttribute('price_old')));
  }

  /**
   *
   * @return float
   */
  public function getPriceWithDiscount()
  {
    $price = $this->getPrice();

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
    $discountPrice = PriceHelper::calcPercent($this->getPrice(), $this->getDiscountPercent());

    //if( PriceHelper::isEmpty($this->getPriceOld()) )
    //{
      return $discountPrice;
    //}
    /*    else
    {
      $oldPriceDiscount = PriceHelper::calcPercent($this->getPriceOld(), $this->getDiscountPercent());

      if( ($this->getPrice() - $discountPrice) < ($this->getPriceOld() - $oldPriceDiscount) )
        return $discountPrice;
      else
        return $oldPriceDiscount;
    }*/
  }
}