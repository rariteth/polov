<?php
namespace argilla\modules\paymentSystem\components;

use argilla\modules\paymentSystem\abstracts\order\QuantityInterface;

class Quantity implements QuantityInterface
{
  private $quantity;

  private $measure;

  public function __construct(float $quantity, string $measure = 'штук')
  {
    $this->quantity = $quantity;
    $this->measure = $measure;
  }

  public function getQuantity(): float
  {
    return $this->quantity;
  }

  public function getMeasure(): string
  {
    return $this->measure;
  }
}