<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\deliveryCalculator\interfaces;

use argilla\order\interfaces\IOrder;

interface IOrderDeliveryCalculator
{
  public function calculateDelivery(IOrder $order);

  public function getCalculatedDeliveryList(IOrder $order);
}