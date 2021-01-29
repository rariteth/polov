<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\basket\traits;

use \PriceHelper;

trait PriceTrait
{
  public function hasDiscount()
  {
    $price = (int) $this->getPrice();
    $priceOld = (int) $this->getPriceOld();
    return $priceOld > $price ? true : false;
  }

  public function getPrice()
  {
    $unitAmount = is_null($this->owner->collectionIndex) || $this->owner->getUnitAmount() == 0 ? 1 : $this->owner->getUnitAmount();
    return round(floatval($this->getAttribute('price')) * $unitAmount);
  }

  public function getPriceOld()
  {
    $unitAmount = is_null($this->owner->collectionIndex) || $this->owner->getUnitAmount() == 0 ? 1 : $this->owner->getUnitAmount();
    return round(floatval($this->getAttribute('price_old')) * $unitAmount);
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

  public function getPriceWithoutDiscount()
  {
    return $this->getPriceWithDiscount() + $this->getRealDiscountPrice();
  }

  public function getEconomy()
  {
    $priceWithoutDiscount = $this->hasDiscount() ? $this->getPriceOld() : $this->getPrice();
    $priceWithDiscount = $this->getPriceWithDiscount();

    return $priceWithDiscount < $priceWithoutDiscount ? $priceWithoutDiscount - $priceWithDiscount : 0;
  }

  /**
   * @return string
   */
  public function getRealDiscountPrice()
  {
    // Если скидка установлена через модуль скидки
    if( isset($this->owner['discount_id']) && $this->owner['discount_id'] )
      $discountPrice = round(floatval($this->owner['price_without_discount'])) - $this->getPrice();
    else
      $discountPrice = PriceHelper::calcPercent($this->getPrice(), $this->getDiscountPercent());

    return $discountPrice;
  }
}