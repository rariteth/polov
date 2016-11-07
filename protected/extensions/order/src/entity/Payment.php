<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\ext\order\entity;

use argilla\ext\order\factory\ConfigurationTrait;
use argilla\ext\order\interfaces\IPayment;
use argilla\ext\order\interfaces\IPaymentType;

class Payment implements IPayment
{
  use ConfigurationTrait;

  /** @var  IPaymentType */
  protected $type;

  /** @var  string */
  protected $system;

  /** @var  string */
  protected $status;

  /**
   * @return int
   */
  public function getType()
  {
    return $this->type;
  }

  /**
   * @param IPaymentType $type
   * @return Payment
   */
  public function setType(IPaymentType $type)
  {
    $this->type = $type;

    return $this;
  }

  /**
   * @return string
   */
  public function getStatus()
  {
    return $this->status;
  }

  /**
   * @param string $status
   * @return Payment
   */
  public function setStatus($status)
  {
    $this->status = $status;
    return $this;
  }

  /**
   * @return string
   */
  public function getSystem()
  {
    return $this->system;
  }

  /**
   * @param string $system
   *
   * @return Payment
   */
  public function setSystem($system)
  {
    $this->system = $system;

    return $this;
  }
}