<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\order\entity;

use argilla\ext\order\factory\ConfigurationTrait;
use argilla\ext\order\interfaces\IDelivery;

class Delivery implements IDelivery
{
  use ConfigurationTrait;

  const TYPE_SELF = 1;

  const TYPE_MOSCOW = 2;

  /** @var  string */
  protected $typeId;

  /** @var  string */
  protected $address;

  /** @var  string */
  protected $sum;

  private $free;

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
*@return Delivery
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
  public function getSum()
  {
    return $this->sum;
  }

  /**
   * @param string $sum
   *
   * @return Delivery
   */
  public function setSum($sum)
  {
    $this->sum = (float) $sum;

    return $this;
  }

  public function isFree()
  {
    return $this->free;
  }

  public function setFree($free)
  {
    $this->free = $free;
  }
}