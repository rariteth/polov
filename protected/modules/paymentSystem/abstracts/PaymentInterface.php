<?php
namespace argilla\modules\paymentSystem\abstracts;

use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;

interface PaymentInterface
{
  public function __construct(PaymentSystemInterface $paymentSystem);

  public function setOrder(PayableOrderInterface $order);

  public function pay(): void;

  public function hold(): void;

  public function refund(): void;
}