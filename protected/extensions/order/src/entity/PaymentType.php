<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\ext\order\entity;

use argilla\ext\order\factory\ConfigurationTrait;
use argilla\ext\order\interfaces\IPaymentType;

class PaymentType implements IPaymentType
{
  use ConfigurationTrait;

  const TYPE_CASH = 1;

  const TYPE_CARD = 3;

  /** @var  integer */
  private $id;

  /** @var  string */
  private $name;

  /**
   * @return int
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @param int $id
   *
   * @return PaymentType
   */
  public function setId($id)
  {
    $this->id = (int) $id;

    return $this;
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
   *
   * @return PaymentType
   */
  public function setName($name)
  {
    $this->name = $name;

    return $this;
  }
}