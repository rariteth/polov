<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\collection\components;

use argilla\collection\interfaces\InterfaceSumManager;
use \FCollectionElementBehavior;

class SumManager implements InterfaceSumManager
{
  public function getSum(FCollection $collection)
  {
    /**
     * @var \argilla\basket\interfaces\InterfaceBasketElement|FCollectionElementBehavior $item
     */

    $sum = 0;

    foreach($collection->getIterator() as $item)
    {
      $sum += $item->collectionAmount * $item->getPriceWithDiscount();
    }

    return $sum;
  }
}