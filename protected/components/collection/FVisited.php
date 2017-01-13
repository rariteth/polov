<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.components.collection
 */
namespace argilla\collection;

use argilla\collection\components\CollectionManager;
use argilla\collection\components\FVisitedCollection;
use argilla\collection\ui\CollectionUI;

/**
 * Class FVisited
 * @package argilla\collection
 * @property CollectionUI $ui
 * @property FVisitedCollection $collection
 */
class FVisited extends CollectionManager
{
  /**
   * @var CollectionUI
   */
  public $ui;

  public function getReverseItems()
  {
    $items = [];

    foreach($this->collection->getIterator() as $key => $item)
    {
      $items[$key] = $item;
    }

    return array_reverse($items);
  }

  public function createUI()
  {
    return new CollectionUI($this->keyCollection, $this->collection);
  }

  public function createCollection($keyCollection, array $compareByItemKeys = [], $useSession = true, $rootCollection = null)
  {
    return new FVisitedCollection($keyCollection, $compareByItemKeys, $useSession, $rootCollection);
  }
} 