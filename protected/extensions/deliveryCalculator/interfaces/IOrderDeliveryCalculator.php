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
  /**
   * Расчет доставку для заказа
   * @param IOrder $order
   *
   * @return mixed
   */
  public function calculateDelivery(IOrder $order);

  /**
   * Расчет доставки для всех типов
   * @param IOrder $order
   *
   * @return mixed
   */
  public function getCalculatedDeliveryList(IOrder $order);
}