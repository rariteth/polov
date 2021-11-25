<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\collection\components;

use argilla\collection\ui\CollectionUI;

abstract class CollectionManager
{
  /**
   * @var CollectionUI
   */
  public $ui;

  /**
   * @var FCollection
   */
  public $collection;

  /**
   * @var string
   */
  public $keyCollection;

  /**
   * @var SumManager
   */
  public $sumManager;

  public function __construct($keyCollection, array $compareByItemKeys = [], $useSession = true, $rootCollection = null)
  {
    $this->keyCollection = $keyCollection;
    $this->collection = $this->createCollection($keyCollection, $compareByItemKeys, $useSession, $rootCollection);
    $this->ui = $this->createUI();
    $this->ui->init();
    $this->sumManager = $this->createSumManager();
  }

  public function getCollection()
  {
    return $this->collection;
  }

  public function isEmpty()
  {
    return $this->collection->isEmpty();
  }

  public function countAmount()
  {
    return $this->collection->countAmount();
  }

  public function count()
  {
    return $this->collection->count();
  }

  public function clear()
  {
    return $this->collection->clear();
  }

  public function getSum()
  {
    return $this->sumManager->getSum($this->collection);
  }

  public function getSumWithoutDiscount()
  {
    return $this->sumManager->getItemSumWithoutDiscount($this->collection);
  }

  public function getSumTotal($fromCach = false)
  {
    return $this->sumManager->getSumTotal($this->collection, $fromCach);
  }

  public function getEconomy()
  {
    return $this->sumManager->getEconomy($this->collection);
  }

  public function addSumTotalCondition(\argilla\collection\interfaces\InterfaceSumTotalCondition $sumTotalCondition)
  {
    $this->sumManager->addCorrectSumTotalCondition($sumTotalCondition);
  }

  /**
   * @return CollectionUI
   */
  abstract protected function createUI();

  protected function createSumManager()
  {
    return new SumManager();
  }

  protected function createCollection($keyCollection, array $compareByItemKeys = [], $useSession = true, $rootCollection = null)
  {
    return new FCollection($keyCollection, $compareByItemKeys, $useSession, $rootCollection);
  }
}