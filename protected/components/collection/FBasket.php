<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.components.collection
 */
namespace argilla\collection;

use argilla\collection\base\CollectionManager;
use argilla\collection\ui\BasketUI;
use \ProductOffer;

/**
 * Class FBasket
 * @package argilla\collection
 * @property BasketUI $ui
 */
class FBasket extends CollectionManager
{
  /**
   * @var BasketUI
   */
  public $ui;

  public function collectionItemSum($index = null)
  {
    $sum = 0;

    /**
     * @var FCollectionElementBehavior $element
     */
    foreach($this->collection->getIterator() as $element)
    {
      $sum += $element->getCollectionItemSum($index);
    }

    return $sum;
  }

  public function getSum()
  {
    return $this->collection->getSum();
  }

  public function getSumTotal()
  {
    $sum = 0;

    /**
     * @var FCollectionElementBehavior $element
     */
    foreach($this->collection->getIterator() as $element)
    {
      $sum += $element->getSumTotal();
    }

    return $sum;
  }

  public function hasSpecialProducts()
  {
    foreach($this->collection->getIterator() as $item)
    {
      $hasSpecial = $item instanceof ProductOffer ? $item->product->special_price : $item->special_price;
      if($hasSpecial)
        return true;
    }
    return false;
  }

  protected function createUI()
  {
    return new BasketUI($this->keyCollection, $this->collection);
  }
}