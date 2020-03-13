<?php

namespace argilla\modules\paymentSystem\abstracts\order;

interface PaymentStatusInterface
{
  // оплата инициирована ожидается завершение
  public function setInvoiced(): void;

  // ошибка в процесе оплаты или оплата не завершене
  public function setError(): void;

  public function setPayed(): void;

  public function setHeld(): void;

  public function setRefunded(): void;

  public function isPayed(): bool;

  public function isHeld(): bool;

  public function isRefunded(): bool;

  public function getStatus(): string;

  public function setStatus(string $status): void;
}