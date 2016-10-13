<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\ext\order\domains;

use argilla\ext\order\interfaces\IOrderItemCollection;
use argilla\ext\order\interfaces\IProduct;

class OrderItemCollection implements IOrderItemCollection
{
  protected $items = [];

  public function add(IProduct $item)
  {
    $this->items[] = $item;
  }

  public function remove(IProduct $item)
  {

  }
}