<?php
namespace argilla\modules\paymentSystem\components;

use argilla\modules\paymentSystem\abstracts\order\CurrencyInterface;

class Currency implements CurrencyInterface
{
  private $name;

  public function __construct(string $name)
  {
    $this->name = $name;
  }

  public function getName(): string
  {
    return $this->name;
  }
}