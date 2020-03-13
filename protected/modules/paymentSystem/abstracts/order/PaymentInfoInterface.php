<?php

namespace argilla\modules\paymentSystem\abstracts\order;

interface PaymentInfoInterface
{
  public function getStatus(): PaymentStatusInterface;
}