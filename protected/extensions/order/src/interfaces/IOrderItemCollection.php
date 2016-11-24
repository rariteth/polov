<?php

namespace argilla\order\interfaces;


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
interface IOrderItemCollection
{
  public function add(IProduct $item);

  public function remove(IProduct $item);
}
