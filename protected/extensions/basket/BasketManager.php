<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\basket;

use \CollectionUI, \FCollectionElementBehavior;

class BasketManager
{
  public function getSum(CollectionUI $basket)
  {
    /**
     * @var \argilla\basket\interfaces\InterfaceBasketElement|FCollectionElementBehavior $item
     */

    $sum = 0;

    foreach($basket->getIterator() as $item)
    {
      $sum += $item->collectionAmount * $item->getPriceWithDiscount();
    }

    return $sum;
  }
}