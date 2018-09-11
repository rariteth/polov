<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\reader;

use argilla\core\property\IProperty;
use argilla\core\property\PropertyTrait;

class Bundle implements IProperty
{
  use PropertyTrait;

  private $items = [];

  /**
   * @param mixed $item
   */
  public function addItem($item)
  {
    if( is_null($item) )
      return;

    $this->items[] = $item;
  }

  public function setItems($items)
  {
    $this->items = $items;
  }

  /**
   * @return mixed[]
   */
  public function getItems()
  {
    return $this->items;
  }

  public function getItem()
  {
    return reset($this->items);
  }

  public function count()
  {
    return count($this->items);
  }
}