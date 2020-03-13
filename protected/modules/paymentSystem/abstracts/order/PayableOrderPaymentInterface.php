<?php

namespace argilla\modules\paymentSystem\abstracts\order;

interface PayableOrderPaymentInterface
{
  //public function getStatus();

  public function invoice(): void;

  public function pay(): void;

  public function hold(): void;

  public function captureHold(): void;

  public function refund(): void;

  public function error(): void;
}