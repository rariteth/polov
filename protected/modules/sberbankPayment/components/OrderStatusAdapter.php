<?php
namespace argilla\modules\sberbankPayment;

use argilla\modules\paymentSystem\abstracts\order\PaymentInfoInterface;
use argilla\modules\paymentSystem\abstracts\order\PaymentStatusInterface;
use argilla\modules\paymentSystem\components\order\PaymentStatus;
use argilla\modules\sberbankPayment\components\api\OrderInfo;

class OrderStatusAdapter implements PaymentInfoInterface
{
  private $orderInfo;

  private $status;

  public function __construct(OrderInfo $orderInfo)
  {
    $this->orderInfo = $orderInfo;
  }

  public function getStatus(): PaymentStatusInterface
  {
    return $this->status;
  }

  private function setStatus()
  {
    $this->status = new PaymentStatus();
    $this->orderInfo->getOrderStatus();
    $this->status->setStatus('123');
  }
}