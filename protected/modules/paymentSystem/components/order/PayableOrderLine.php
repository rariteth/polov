<?php
namespace argilla\modules\paymentSystem\components\order;

use argilla\modules\paymentSystem\abstracts\order\MoneyInterface;
use argilla\modules\paymentSystem\abstracts\order\PayableOrderLineInterface;
use argilla\modules\paymentSystem\abstracts\order\QuantityInterface;
use argilla\modules\paymentSystem\components\Money;

class PayableOrderLine implements PayableOrderLineInterface
{
  private $name;

  private $quantity;

  private $price;

  private $id;

  private $category;

  public function __construct(string $name, MoneyInterface $price, QuantityInterface $quantity)
  {
    $this->name = $name;
    $this->price = $price;
    $this->quantity = $quantity;
  }

  public function setId(string $id)
  {
    $this->id = $id;
  }

  public function setCategory(string $category)
  {
    $this->category = $category;
  }

  public function getId(): string
  {
    return $this->id;
  }

  public function getName(): string
  {
    return $this->name;
  }

  public function getCategory(): string
  {
    return $this->category;
  }

  public function getQuantity(): QuantityInterface
  {
    return $this->quantity;
  }

  public function getPrice(): MoneyInterface
  {
    return $this->price;
  }

  public function getSum(): MoneyInterface
  {
    $sum = clone $this->price;
    $sum->multiply($this->quantity->getQuantity());

    return new Money($this->price->getFloatValue(), $this->price->getCurrency());
  }
}