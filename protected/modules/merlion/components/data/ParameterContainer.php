<?php

namespace argilla\modules\merlion\components\data;

use argilla\catalog\dto\ParameterGroup;

class ParameterContainer
{
  private $productId;

  private $name;

  private $value;

  private $type;

  private $syncId;

  private $group;

  public function __construct($name, $value, $productId)
  {
    $this->name = $name;
    $this->value = $value;
    $this->productId = $productId;
  }

  /**
   * @return mixed
   */
  public function getProductId()
  {
    return $this->productId;
  }

  /**
   * @return mixed
   */
  public function getName()
  {
    return $this->name;
  }

  /**
   * @return mixed
   */
  public function getValue()
  {
    return $this->value;
  }

  /**
   * @return mixed
   */
  public function getType()
  {
    return $this->type;
  }

  /**
   * @return mixed
   */
  public function getSyncId()
  {
    return $this->syncId;
  }

  /**
   * @param mixed $syncId
   *
   * @return ParameterContainer
   */
  public function setSyncId($syncId)
  {
    $this->syncId = $syncId;

    return $this;
  }

  /**
   * @return ParameterGroup|null
   */
  public function getGroup()
  {
    return $this->group;
  }

  /**
   * @param ParameterGroup $groupId
   *
   * @return ParameterContainer
   */
  public function setGroup(ParameterGroup $group)
  {
    $this->group = $group;

    return $this;
  }
}