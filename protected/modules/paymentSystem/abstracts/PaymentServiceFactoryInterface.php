<?php

namespace argilla\modules\paymentSystem\abstracts;

interface PaymentServiceFactoryInterface extends PayableOrderFactoryInterface
{
  public function __construct(PaymentSystemInterface $paymentSystem);

  public function createPaymentService(): PaymentServiceInterface;

  public function createPayment(): PaymentInterface;

}