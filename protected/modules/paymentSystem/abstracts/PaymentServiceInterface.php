<?php
namespace argilla\modules\paymentSystem\abstracts;

use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;

interface PaymentServiceInterface
{
  public function __construct(PaymentSystemInterface $paymentSystem);

  public function setOrder(PayableOrderInterface $order);

  public function createPaymentUrl(): ?string;

  /** Первод ходла в одлату */
  public function captureHold(): void;

  /** Возврат */
  public function refund(): void;

  public function getOrderInfo();
}