<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */


namespace argilla\order\interfaces;


interface IOrder
{
  /**
   * @return integer
   */
  public function getId();

  /**
   * @return integer
   */
  public function setId($id);

  /**
   * @return integer
   */
  public function getOperatorId();

  /**
   * @return IProduct[]
   */
  public function getProducts();

  public function addProduct(IProduct $product);

  /**
   * @return IOrderDelivery
   */
  public function getDelivery();

  /**
   * @return IPayment
   */
  public function getPayment();

  /**
   * @return IBuyer
   */
  public function getBuyer();

  /**
   * внешний Id заказа
   * @return string
   */
  public function getExternalId();

  /**
   * @param string $externalId
   */
  public function setExternalId($externalId);

  /**
   * @return \DateTime
   */
  public function getCreatedAt();

  /**
   * @return \DateTime
   */
  public function setCreatedAt(\DateTime $dateTime);

  public function getType();

  public function setType($type);

  public function getSum();

  public function setSum($sum);

  /**
   * @return string
   */
  public function getManagerComment();

  /**
   * @param string $managerComment
   * @return $this
   */
  public function setManagerComment($managerComment);

  /**
   * @return string
   */
  public function getComment();

  /**
   * @param string $comment
   * @return $this
   */
  public function setComment($comment);

  /**
   * @return IStatus
   */
  public function getStatus();

  /**
   * @param IStatus $status
   */
  public function setStatus($status);

  /**
   * Произвольное занчение
   * @param string $field
   * @param array|string $value
   */
  public function setCustomField($field, $value);

  /**
   * Возвращает поле $field
   * @param string $field
   * @return string|array
   */
  public function getCustomField($field);
}