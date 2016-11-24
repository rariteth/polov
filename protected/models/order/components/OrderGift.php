<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\ext\order\domains\Order;
use argilla\ext\order\domains\ProductItem;

class OrderGift
{
  /**
   * @var ProductItem[]
   */
  protected $gifts;

  /**
   * @var Order $order
   */
  protected $order;

  public function __construct(Order $order)
  {
    $this->order = $order;
  }

  public function hasGifts()
  {
    return count($this->getGifts()) > 0;
  }

  /**
   * @return ProductItem[]
   */
  public function getGifts()
  {
    if( is_null($this->gifts) )
    {
      foreach($this->order->getProducts() as $orderProduct)
      {
        foreach($orderProduct->getItems() as $item)
        {
          if( $item->getType() == SportivHelper::GIFT_OFFER_TYPE )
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
      $price += floatval($item->getPrice()) * $item->getAmount();
    }

    return $price;
  }
}