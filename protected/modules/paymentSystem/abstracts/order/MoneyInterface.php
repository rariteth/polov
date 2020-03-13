<?php
namespace argilla\modules\paymentSystem\abstracts\order;

interface MoneyInterface
{
  public function getMinimalUnit(): int;

  public function getCurrency(): CurrencyInterface;

  public function getFloatValue(): float;

  public function multiply(float $value);
}