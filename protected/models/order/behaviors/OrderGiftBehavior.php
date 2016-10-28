<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class OrderGiftBehavior
 * @property Order $owner
 */
class OrderGiftBehavior extends SBehavior
{
  /**
   * @var OrderProductItem[]
   */
  protected $gifts;

  public function hasGifts()
  {
    return count($this->getGifts()) > 0;
  }

  /**
   * @return OrderProductItem[]
   */
  public function getGifts()
  {
    if( is_null($this->gifts) )
    {
      foreach($this->owner->products as $orderProduct)
      {
        foreach($orderProduct->getItems(SportivHelper::GIFT_OFFER_TYPE) as $item)
        {
          $this->gifts[] = $item;
        }
      }
    }

    return $this->gifts;
  }

  public function getGiftPrice()
  {
    $price = 0;
    foreach($this->getGifts() as $item)
    {
      $price += floatval($item->price) * $item->amount;
    }

    return $price;
  }
}