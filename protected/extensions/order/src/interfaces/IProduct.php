<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */


namespace argilla\order\interfaces;


use argilla\order\domains\ProductItem;

interface IProduct
{
  /**
   * @return integer
   */
  public function getId();

  /**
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
   * @return integer
   */
  public function getOwnerId();

  /**
   * @param int $ownerId
   *
   * @return Product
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

  /**
   * @return string
   */
  public function getGuid();

  /**
   * @param string $guid
   */
  public function setGuid($guid);

  public function addItem(IProductItem $item);

  /**
   * @return ProductItem[]
   */
  public function getItems();

  /**
   * @param ProductItem[] $items
   */
  public function setItems($items);

  public function setPartitionId($partitionId);

  public function getPartitionId();
}