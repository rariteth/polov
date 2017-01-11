<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\collection;

use argilla\collection\base\FCollection;

class FVisitedCollection extends FCollection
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
}