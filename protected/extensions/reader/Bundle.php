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

  private $properties;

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

  public function setProperty($property)
  {
    $this->properties[$property] = $property;
  }

  public function setPropertyValue($property, $value)
  {
    $this->properties[$property] = $value;
  }

  public function is($property)
  {
    return isset($this->properties[$property]);
  }

  public function getProperty($property)
  {
    return $this->is($property) ? $this->properties[$property] : null;
  }

  public function count()
  {
    return count($this->items);
  }
}