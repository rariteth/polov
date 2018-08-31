<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\interfaces;

interface IOrderRepository
{
  /**
   * @param integer $orderId
   *
   * @return \argilla\order\domains\Order
   */
  public function getOrderById($orderId);

  /**
   * @param \argilla\order\entity\Order $order
   *
   * @return \argilla\order\domains\Order
   */
  public function createOrder(\argilla\order\entity\Order $order);

  /**
   * @param \argilla\order\entity\Order $order

   */
  public function updateOrder(\argilla\order\entity\Order $order);

  /**
   * @param integer $orderId
   *
   * @return boolean
   */
  public function isSetOrder($orderId);
}