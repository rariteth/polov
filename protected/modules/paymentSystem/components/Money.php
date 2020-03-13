<?php
declare(strict_types = 1);

namespace argilla\modules\paymentSystem\components;

use argilla\modules\paymentSystem\abstracts\order\CurrencyInterface;
use argilla\modules\paymentSystem\abstracts\order\MoneyInterface;

class Money implements MoneyInterface
{
  private $price;

  private $currency;

  public function __construct(float $price, CurrencyInterface $currency)
  {
    $this->price = $price;
    $this->currency = $currency;
  }

  public function getMinimalUnit(): int
  {
    return (int) $this->price * 100;
  }

  public function getCurrency(): CurrencyInterface
  {
    return $this->currency;
  }

  public function getFloatValue(): float
  {
    return $this->price;
  }

  public function multiply(float $value)
  {
    $this->price = $this->price * $value;
  }
}