<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\ext\order\entity;

use argilla\ext\order\factory\ConfigurationTrait;
use argilla\ext\order\interfaces\IPayment;

class Payment implements IPayment
{
  use ConfigurationTrait;

  /** @var  integer */
  protected $id;

  /** @var integer */
  protected $typeId;

  /** @var string */
  protected $name;

  /** @var string */
  protected $system;

  /** @var string */
  protected $status;

  /**
   * @param $id
   * @return $this
   */
  public function setId($id)
  {
    $this->id = (int) $id;
    return $this;
  }

  /**
   * @return int
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @param integer $typeId
   */
  public function setTypeId($typeId)
  {
    $this->typeId = $typeId;
  }

  /**
   * @return integer $typeId
   */
  public function getTypeId()
  {
    return $this->typeId;
  }

  /**
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string $name
   */
  public function getName()
  {
    return $this->name;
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

  /**
   * @return bool
   */
  public function isEmpty()
  {
    return empty($this->getTypeId());
  }
}