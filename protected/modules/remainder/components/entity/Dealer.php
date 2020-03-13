<?php

namespace argilla\modules\remainder\components\entity;

class Dealer
{
  private $id;

  private $name;

  private $description;

  private $code;

  private $logisticRule;

  /**
   * @return mixed
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @param mixed $id
   *
   * @return self
   */
  public function setId($id)
  {
    $this->id = $id;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getName()
  {
    return $this->name;
  }

  public function setName(string $name): self
  {
    $this->name = $name;

    return $this;
  }

  public function getDescription(): string
  {
    return $this->description;
  }

  public function setDescription(string $description): self
  {
    $this->description = $description;

    return $this;
  }

  public function getCode(): string
  {
    return $this->code;
  }

  public function setCode(string $code): self
  {
    $this->code = $code;

    return $this;
  }

  public function getLogisticRule(): LogisticRule
  {
    return $this->logisticRule;
  }

  public function setLogisticRule(LogisticRule $logisticRule): self
  {
    $this->logisticRule = $logisticRule;

    return $this;
  }
}