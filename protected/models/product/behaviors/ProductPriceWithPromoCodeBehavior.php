<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class ProductPriceWithPromoCodeBehavior
 * @property Product $owner
 */
class ProductPriceWithPromoCodeBehavior extends CBehavior
{
  protected $discount;

  /**
   * @return string
   */
  public function getPrice()
  {
    $price = floatval($this->owner->getAttribute('price'));

    if( $discount = $this->getDiscountPercent() )
    {
      $price = $price - PriceHelper::getPercent($price, $discount);
    }

    return $price;
  }

  /**
   * @return string
   */
  public function getPriceOld()
  {
    $priceOld = floatval($this->owner->getAttribute('price'));
    $priceFaceOld = floatval($this->owner->getAttribute('price_old'));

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
    $discountPrice = PriceHelper::getPercent(floatval($this->owner->getAttribute('price')), $this->getDiscountPercent());

    if( PriceHelper::isEmpty($this->owner->getAttribute('price_old')) )
    {
      return $discountPrice;
    }
    else
    {
      $oldPriceDiscount = PriceHelper::getPercent(floatval($this->owner->getAttribute('price_old')), $this->getDiscountPercent());

      if( (floatval($this->owner->getAttribute('price')) - $discountPrice) < (floatval($this->owner->getAttribute('price_old')) - $oldPriceDiscount) )
        return $discountPrice;
      else
        return $oldPriceDiscount;
    }
  }

  /**
   * @return mixed
   */
  protected function getDiscountPercent()
  {
    if( is_null($this->discount) )
    {
      $product = $this->owner instanceof Product ? $this->owner : $this->owner->product;

      if( isset(Yii::app()->promo) )
      {
        $this->discount = Yii::app()->promo->getDiscount($product);
      }
    }

    return $this->discount;
  }
}