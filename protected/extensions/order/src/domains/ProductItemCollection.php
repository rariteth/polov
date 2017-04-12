<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\domains;

use argilla\order\interfaces\IProductItem;
use argilla\order\interfaces\IProductItemCollection;

class ProductItemCollection implements IProductItemCollection
{
  /**
   * @var IProductItem[] $items
   */
  protected $items = [];

  public function addItem(IProductItem $item)
  {
    $this->items[] = $item;
  }

  /**
   * @param bool $withHidden
   *
   * @return IProductItem[]
   */
  public function getItems($withHidden = false)
  {
    if( $withHidden )
      return $this->items;

    return $this->getFilteredItems('hiddenParameter');
  }

  /**
   * @param string|array $type
   *
   * @return IProductItem[]
   */
  public function getItemsByType($type)
  {
    $types = is_array($type) ? $type : [$type];

    $items = [];
    foreach($this->items as $item)
    {
      if( in_array($item->getType(), $types) )
        $items[] = $item;
    }

    return $items;
  }

  /**
   * @param string|array $type
   *
   * @return IProductItem
   */
  public function getItemByType($type)
  {
    return \Arr::reset($this->getItemsByType($type));
  }

  /**
   * @param string|array $name
   *
   * @return IProductItem[]
   */
  public function getItemsByName($name)
  {
    $names = is_array($name) ? $name : [$name];

    $items = [];
    foreach($this->items as $item)
    {
      if( in_array($item->getName(), $names) )
        $items[] = $item;
    }

    return $items;
  }

  /**
   * @param string|array $name
   *
   * @return IProductItem
   */
  public function getItemByName($name)
  {
    return \Arr::reset($this->getItemsByName($name));
  }

  /**
   * @param string|array $exclude
   *
   * @return IProductItem[]
   */
  public function getFilteredItems($exclude)
  {
    $excludeList = is_array($exclude) ? $exclude : [$exclude];

    $items = [];
    foreach($this->items as $item)
    {
      if( !in_array($item->getType(), $excludeList) )
        $items[] = $item;
    }

    return $items;
  }
}