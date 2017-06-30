<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\order\domains;

use argilla\order\interfaces\IOrderItemCollection;
use argilla\order\interfaces\IProduct;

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