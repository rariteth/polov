<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\reader;

class Bundle
{
  private $items;


  /**
   * @param mixed $item
   */
  public function addItem($item)
  {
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
}