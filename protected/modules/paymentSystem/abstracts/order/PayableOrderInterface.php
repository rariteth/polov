<?php

namespace argilla\modules\paymentSystem\abstracts\order;

interface PayableOrderInterface
{
  public function getSiteOrderId(): string;

  public function getPaymentSystemOrderId(): string;

  public function setPaymentSystemOrderId($id): void;

  public function getSum(): MoneyInterface;

  public function getCreatedAt(): \DateTime;

  /** @return PayableOrderLineInterface[] */
  public function getLines(): array;

  public function setCurrency(CurrencyInterface $currency);

  public function getPayment(): PayableOrderPaymentInterface;
}