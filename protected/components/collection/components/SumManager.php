<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\collection\components;

use argilla\collection\interfaces\InterfaceSumManager;
use argilla\collection\interfaces\InterfaceSumTotalCondition;
use \FCollectionElementBehavior;

class SumManager implements InterfaceSumManager
{
  /**
   * @var InterfaceSumTotalCondition[]
   */
  protected $sumTotalCondition = [];

  public function getSumTotal(FCollection $collection)
  {
    $sum = $this->getSum($collection);

    foreach($this->sumTotalCondition as $condition)
    {
      $condition->correctSum($sum);
    }

    return $sum;
  }

  public function getSum(FCollection $collection)
  {
    $sum = 0;

    foreach($collection->getIterator() as $item)
    {
      $sum += $this->getItemSum($item);
    }

    return $sum;
  }

  /**
   * @param \argilla\basket\interfaces\InterfaceBasketElement|FCollectionElementBehavior $item
   *
   * @return mixed
   */
  public function getItemSum($item)
  {
    return $item->collectionAmount * $item->getPriceWithDiscount();
  }

  public function addCorrectSumTotalCondition(InterfaceSumTotalCondition $sumTotalCondition)
  {
    $this->sumTotalCondition[] = $sumTotalCondition;
  }
}