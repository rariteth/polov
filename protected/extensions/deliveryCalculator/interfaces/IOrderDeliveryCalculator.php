<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\deliveryCalculator\interfaces;

use argilla\order\domains\Order;

interface IOrderDeliveryCalculator
{
  /**
   * Расчет доставку для заказа
   * @param Order $order
   *
   * @return mixed
   */
  public function calculateDelivery(Order $order);

  /**
   * Расчет доставки для всех типов
   * @param Order $order
   *
   * @return mixed
   */
  public function getCalculatedDeliveryList(Order $order);
}