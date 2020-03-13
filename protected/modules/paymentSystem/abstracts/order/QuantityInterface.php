<?php
namespace argilla\modules\paymentSystem\abstracts\order;

interface QuantityInterface
{
  public function getQuantity(): float;

  public function getMeasure(): string;
}