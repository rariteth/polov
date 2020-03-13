<?php

namespace argilla\modules\paymentSystem\abstracts\order;

interface PayableOrderLineInterface
{
  public function getId(): string;

  public function getName(): string;

  public function getCategory(): string;

  public function getQuantity(): QuantityInterface;

  public function getPrice(): MoneyInterface;

  public function getSum(): MoneyInterface;
}