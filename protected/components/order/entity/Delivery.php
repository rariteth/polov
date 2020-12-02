<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\entity;

use argilla\order\factory\ConfigurationTrait;
use argilla\order\interfaces\IOrderDelivery;
use argilla\order\traits\RetailCrmCodeTrait;

class Delivery implements IOrderDelivery
{
  use ConfigurationTrait;
  use GetSetTrait;
  use RetailCrmCodeTrait;

  const TYPE_SELF = 1;

  const TYPE_MOSCOW = 2;

  /** @var string */
  protected $typeId;

  /** @var string */
  protected $address;

  /** @var string */
  protected $price;

  /** @var boolean */
  protected $free;

  /** @var string */
  protected $name;

  /** @var integer */
  protected $distance;

  protected $minPeriod;

  protected $maxPeriod;

  protected $pickpointId;

  public function __construct()
  {
    $this->setTypeId(0);
    $this->setAddress('');
    $this->setPrice(0);
    $this->setFree(false);
    $this->setName('');
    $this->setDistance(0);
    $this->setPickpointId(0);
    $this->valid();
  }

  /**
   * Показывать ли доставку
   * @return bool
   */
  public function isShow()
  {
    if( $this->isEmpty() )
      return false;

    if( !$this->isFree() && empty($this->getPrice()) )
      return false;
    return true;
  }

  /**
   * @return string
   */
  public function getTypeId()
  {
    return $this->typeId;
  }

  /**
   * @param string $typeId
   *
   * @return Delivery
   */
  public function setTypeId($typeId)
  {
    $this->typeId = $typeId;

    return $this;
  }

  /**
   * @return string
   */
  public function getAddress()
  {
    return $this->address;
  }

  /**
   * @param string $address
   *
   * @return Delivery
   */
  public function setAddress($address)
  {
    $this->address = $address;

    return $this;
  }

  /**
   * @return string
   */
  public function getPrice()
  {
    return $this->price;
  }

  /**
   * @param string $price
   *
   * @return Delivery
   */
  public function setPrice($price)
  {
    $this->price = (float)$price;

    return $this;
  }

  public function isFree()
  {
    return $this->free;
  }

  public function setFree($value)
  {
    $this->free = (boolean)$value;
  }

  /**
   * @return bool
   */
  public function isEmpty()
  {
    return empty($this->getTypeId());
  }

  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }

  /**
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }

  /**
   * @return integer
   */
  public function getDistance()
  {
    return $this->distance;
  }

  /**
   * @param integer $distance
   */
  public function setDistance($distance)
  {
    $this->distance = intval($distance);
  }

  /**
   * @return mixed
   */
  public function getMinPeriod()
  {
    return $this->minPeriod;
  }

  /**
   * @param int $days
   */
  public function setMinPeriod($days)
  {
    $this->minPeriod = $days;
  }

  /**
   * @return mixed
   */
  public function getMaxPeriod()
  {
    return $this->maxPeriod;
  }

  /**
   * @param int $days
   */
  public function setMaxPeriod($days)
  {
    $this->maxPeriod = $days;
  }

  public function isValid()
  {
    return $this->valid;
  }

  public function noValid()
  {
    $this->valid = false;
  }

  public function valid()
  {
    $this->valid = true;
  }

  /**
   * @return mixed
   */
  public function getPickpointId()
  {
    return $this->pickpointId;
  }

  /**
   * @param mixed $id
   */
  public function setPickpointId($id)
  {
    $this->pickpointId = $id;
  }
}