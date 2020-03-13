<?php
namespace argilla\modules\paymentSystem\abstracts;

use argilla\modules\paymentSystem\value\FieldList;

abstract class AbstractPaymentSystem
{
  private $name;

  private $active = 0;

  private $description = '';

  private $fieldList;

  private $factoryClass;

  public function __construct()
  {
    $this->fieldList = new FieldList();
  }

  /**
   * @return mixed
   */
  public function getName(): string
  {
    return $this->name;
  }

  /**
   * @param mixed $name
   *
   * @return AbstractPaymentSystem
   */
  public function setName($name)
  {
    $this->name = $name;

    return $this;
  }

  /**
   * @return mixed
   */
  public function isActive()
  {
    return $this->active;
  }

  /**
   * @param mixed $active
   *
   * @return AbstractPaymentSystem
   */
  public function setActive($active)
  {
    $this->active = $active;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getDescription(): string
  {
    return $this->description;
  }

  /**
   * @param mixed $description
   *
   * @return AbstractPaymentSystem
   */
  public function setDescription($description)
  {
    $this->description = $description;

    return $this;
  }

  public function fieldList(): FieldList
  {
    return $this->fieldList;
  }

  /**
   * @return mixed
   */
  public function getFactoryClass()
  {
    return $this->factoryClass;
  }

  public function setFactoryClass(string $factoryClass): self
  {
    $this->factoryClass = $factoryClass;

    return $this;
  }
}