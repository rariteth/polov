<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\interfaces;

interface IProduct
{
  /**
   * primaryKey из таблицы {{order_product}}
   *
   * @return integer
   */
  public function getId();

  /**
   * primaryKey из таблицы {{order_product}}
   * @param integer $id
   *
   * @return $this
   */
  public function setId($id);

  /**
   * @return integer
   */
  public function getOrderId();

  /**
   * id элемента козины из внешней таблици, для продуктов это product_id
   * @return integer
   */
  public function getOwnerId();

  /**
   * id элемента козины из внешней таблици, для продуктов это product_id
   * @param int $ownerId
   */
  public function setOwnerId($ownerId);

  /**
   * @return string
   */
  public function getType();

  /**
   * @return string
   */
  public function getName();

  /**
   * @return float
   */
  public function getPrice();

  /**
   * @return float
   */
  public function getSum();

  /**
   * @return float
   */
  public function getDiscount();

  /**
   * @param $discount
   */
  public function setDiscount($discount);

  /**
   * @return integer
   */
  public function getCount();

  /**
   * @return string
   */
  public function getUrl();

  /**
   * @return string
   */
  public function getImage();

  /**
   * @return string
   */
  public function getArticul();

  public function setArticul($articul);

  /**
   * @return string
   */
  public function getGuid();

  /**
   * @param string $guid
   */
  public function setGuid($guid);

  /**
   * @return IProductItemCollection
   */
  public function items();

  public function setPartitionId($partitionId);

  public function getPartitionId();

  public function setGroupId($groupId);

  public function getGroupId();
}