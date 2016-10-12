<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\order\domains;

use argilla\ext\order\interfaces\IDelivery;

class Delivery implements  IDelivery
{
  /** @var  string */
  private $typeId;

  /** @var  string */
  private $address;

  /** @var  string */
  private $sum;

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
}