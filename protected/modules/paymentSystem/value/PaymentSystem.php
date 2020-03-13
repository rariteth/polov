<?php
namespace argilla\modules\paymentSystem\value;

use argilla\modules\paymentSystem\abstracts\AbstractPaymentSystem;
use argilla\modules\paymentSystem\abstracts\PaymentServiceFactoryInterface;
use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;

class PaymentSystem extends AbstractPaymentSystem implements PaymentSystemInterface
{
  private $typeId;

  private $merchantId;

  public function getTypeId(): string
  {
    return $this->typeId;
  }

  public function setTypeId(string $typeId): self
  {
    $this->typeId = $typeId;

    return $this;
  }

  public function getMerchantId(): string
  {
    return $this->merchantId;
  }

  public function setMerchantId(string $merchantId): self
  {
    $this->merchantId = $merchantId;

    return $this;
  }

  public function getPaymentServiceFactory(): PaymentServiceFactoryInterface
  {
    $class = $this->getFactoryClass();

    return  new $class($this);
  }
}