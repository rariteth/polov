<?php

namespace argilla\order\entity;

use argilla\order\traits\RetailCrmCodeTrait;

class Unit
{
  use RetailCrmCodeTrait;

  protected $id;

  protected $name = '';

  public function getId()
  {
    return $this->id;
  }

  public function setId($id): void
  {
    $this->id = $id;
  }

  public function getName(): string
  {
    return $this->name;
  }

  public function setName(string $name): void
  {
    $this->name = $name;
  }
}