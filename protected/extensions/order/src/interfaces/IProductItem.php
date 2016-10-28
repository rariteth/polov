<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\order\interfaces;

interface IProductItem
{
  /**
   * @return mixed
   */
  public function getOwnerId();

  /**
   * @param mixed $ownerId
   *
   * @return ProductItem
   */
  public function setOwnerId($ownerId);

  /**
   * @return mixed
   */
  public function getType();

  /**
   * @param mixed $type
   *
   * @return ProductItem
   */
  public function setType($type);

  /**
   * @return mixed
   */
  public function getPk();

  /**
   * @param mixed $pk
   *
   * @return ProductItem
   */
  public function setPk($pk);

  /**
   * @return mixed
   */
  public function getName();

  /**
   * @param mixed $name
   *
   * @return ProductItem
   */
  public function setName($name);

  /**
   * @return mixed
   */
  public function getAmount();

  /**
   * @param mixed $amount
   *
   * @return ProductItem
   */
  public function setAmount($amount);

  /**
   * @return mixed
   */
  public function getPrice();

  /**
   * @param mixed $price
   *
   * @return ProductItem
   */
  public function setPrice($price);

  /**
   * @return mixed
   */
  public function getValue();

  /**
   * @param mixed $value
   *
   * @return ProductItem
   */
  public function setValue($value);
}