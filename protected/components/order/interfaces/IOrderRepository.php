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
   * @return IOrder
   */
  public function getOrderById($orderId);

  public function createOrder(IOrder $order);

  public function updateOrder(IOrder $order);

  /**
   * @param integer $orderId
   *
   * @return boolean
   */
  public function isSetOrder($orderId);

  /**
   * @param integer $orderId
   *
   * @return IProduct[]
   */
  //public function getProductsByOrderId($orderId);

  /**
   * @param integer $orderId
   *
   * @return IBuyer
   */
  //public function getBuyerByOrderId($orderId);

  /**
   * @param integer $orderId
   *
   * @return IOrderDelivery
   */
  //public function getDeliveryByOrderId($orderId);

  /**
   * @param IOrder $order
   *
   * @return IOrder
   */
  //public function createOrder(IOrder $order);

  /**
   * @param IProduct $product
   *
   * @return IProduct
   */
  //public function createProduct(IProduct $product);

  /**
   * @param IBuyer $buyer
   *
   * @return IBuyer
   */
  //public function createBuyer(IBuyer $buyer);

  /**
   * @param IOrderDelivery $delivery
   *
   * @return IOrderDelivery
   */
  //public function createDelivery(IOrderDelivery $delivery);

  /**
   * @param IOrder $order
   *
   * @return IOrder
   */
  //public function updateOrder(IOrder $order);

  /**
   * @param IProduct $product
   *
   * @return IProduct
   */
  //public function updateProduct(IProduct $product);

  /**
   * @param IBuyer $buyer
   *
   * @return IBuyer
   */
  //public function updateBuyer(IBuyer $buyer);

  /**
   * @param IOrderDelivery $delivery
   *
   * @return IOrderDelivery
   */
  //public function updateDelivery(IOrderDelivery $delivery);










  //public function updateUpdate(IOrder $order);

  //public function createProduct(IProduct $product, $orderId);

  //public function createBuyer(IBuyer $buyer, $orderId);
}