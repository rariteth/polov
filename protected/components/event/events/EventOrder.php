<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class EventOrder extends ArgillaEvent
{
  /**
   * @var Order
   */
  protected $order;

  public function __construct($order)
  {
    $this->order = $order;
  }

  public function getOrder()
  {
    return $this->order;
  }
}