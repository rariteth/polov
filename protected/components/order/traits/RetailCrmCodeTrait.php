<?php

namespace argilla\order\traits;

trait RetailCrmCodeTrait
{
  protected $retailCrmCode = '';

  public function setRetailCrmCode(string $code): void
  {
    $this->retailCrmCode = $code;
  }

  public function getRetailCrmCode(): string
  {
    return $this->retailCrmCode;
  }
}