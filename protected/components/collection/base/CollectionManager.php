<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\collection\base;

use argilla\collection\ui\CollectionUI;

abstract class CollectionManager
{
  public $ui;

  public $collection;

  public $keyCollection;

  public function __construct($keyCollection, array $compareByItemKeys = [], $useSession = true, $rootCollection = null)
  {
    $this->keyCollection = $keyCollection;
    $this->collection = $this->createCollection($keyCollection, $compareByItemKeys, $useSession, $rootCollection);
    $this->ui = $this->createUI();
    $this->ui->init();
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
    return $this->getSum();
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

  /**
   * @return CollectionUI
   */
  abstract protected function createUI();

  protected function createCollection($keyCollection, array $compareByItemKeys = [], $useSession = true, $rootCollection = null)
  {
    return new FCollection($keyCollection, $compareByItemKeys, $useSession, $rootCollection);
  }
}