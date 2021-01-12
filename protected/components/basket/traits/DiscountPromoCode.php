<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\basket\traits;

use \Product, \Yii;

trait DiscountPromoCode
{
  protected $discountPercent;

  public function getDiscountPercent()
  {
    if( is_null($this->discountPercent) )
    {
      $product = $this instanceof Product ? $this->owner : $this->owner->product;

      if( isset(Yii::app()->promo) )
      {
        $this->discountPercent = Yii::app()->promo->getDiscount($product);
      }
    }

    return $this->discountPercent;
  }

  public function setDiscountPercent($percent)
  {
    $this->discountPercent = $percent;
  }
}