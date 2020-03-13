<?php

namespace argilla\modules\paymentSystem\components\order;

use argilla\modules\paymentSystem\abstracts\order\PaymentStatusInterface;

class PaymentStatus implements PaymentStatusInterface
{
  public function setInvoiced(): void
  {
    // TODO: Implement setInvoiced() method.
  }

  public function setPayed(): void
  {
    // TODO: Implement setPayed() method.
  }

  public function setHeld(): void
  {
    // TODO: Implement setHeld() method.
  }

  public function setRefunded(): void
  {
    // TODO: Implement setRefunded() method.
  }

  public function isPayed(): bool
  {
    // TODO: Implement isPayed() method.
  }

  public function isHeld(): bool
  {
    // TODO: Implement isHeld() method.
  }

  public function isRefunded(): bool
  {
    // TODO: Implement isRefunded() method.
  }

  public function getStatus(): string
  {
    // TODO: Implement getStatus() method.
  }

  public function setStatus(string $status): void
  {
    // TODO: Implement setStatus() method.
  }

  public function setError(): void
  {
    // TODO: Implement setError() method.
  }
}