<?php

namespace argilla\modules\paymentSystem\components\order;

use argilla\modules\paymentSystem\abstracts\order\PaymentInfoInterface;
use argilla\modules\paymentSystem\abstracts\order\PaymentStatusInterface;

class PaymentInfo implements PaymentInfoInterface
{
  private $status;

  public function __construct()
  {
    $this->status = new PaymentStatus();
  }

  public function getStatus(): PaymentStatusInterface
  {
    return $this->status;
  }
}