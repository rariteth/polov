<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\entity;

use argilla\order\factory\ConfigurationTrait;

/**
 * Class ProductItem
 * @package argilla\order\entity
 * @mixin ConfigurationTrait
 */
class ProductItem
{
  use ConfigurationTrait;

  protected $ownerId;

  protected $type;

  protected $pk;

  protected $name;

  protected $amount;

  protected $price;

  protected $value;

  public function __construct()
  {
    $this->setPk('');
    $this->setName('');
    $this->setType('');
    $this->setAmount('');
    $this->setPrice('');
    $this->setValue('');
  }

  /**
   * @return mixed
   */
  public function getOwnerId()
  {
    return $this->ownerId;
  }

  /**
   * @param mixed $ownerId
   *
   * @return ProductItem
   */
  public function setOwnerId($ownerId)
  {
    $this->ownerId = $ownerId;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getType()
  {
    return $this->type;
  }

  /**
   * @param mixed $type
   *
   * @return ProductItem
   */
  public function setType($type)
  {
    $this->type = $type;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getPk()
  {
    return $this->pk;
  }

  /**
   * @param mixed $pk
   *
   * @return ProductItem
   */
  public function setPk($pk)
  {
    $this->pk = $pk;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getName()
  {
    return $this->name;
  }

  /**
   * @param mixed $name
   *
   * @return ProductItem
   */
  public function setName($name)
  {
    $this->name = $name;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getAmount()
  {
    return $this->amount;
  }

  /**
   * @param mixed $amount
   *
   * @return ProductItem
   */
  public function setAmount($amount)
  {
    $this->amount = $amount;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getPrice()
  {
    return $this->price;
  }

  /**
   * @param mixed $price
   *
   * @return ProductItem
   */
  public function setPrice($price)
  {
    $this->price = $price;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getValue()
  {
    return $this->value;
  }

  /**
   * @param mixed $value
   *
   * @return ProductItem
   */
  public function setValue($value)
  {
    $this->value = $value;

    return $this;
  }
}