<?php
namespace argilla\modules\paymentSystem\abstracts\order;

interface CurrencyInterface
{
  public function getName(): string;
}