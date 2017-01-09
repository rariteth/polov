<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.components.collection
 */
class FVisited extends FCollectionUI
{
  public $maxElementAmount = 10;

  public function add($data, $restore = false)
  {
    if( !$this->isInCollection($data) )
    {
      if( $this->count() >= $this->maxElementAmount )
      {
        $element = reset($this->collectionTree);
        $this->remove($element->index);
      }
      $this->addInner($data);
      $this->update(false);
    }
  }

  public function getReverseItems()
  {
    $items = [];

    foreach($this->getIterator() as $key => $item)
    {
      $items[$key] = $item;
    }

    return array_reverse($items);
  }
} 