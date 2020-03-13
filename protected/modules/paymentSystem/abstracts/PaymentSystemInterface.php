<?php

namespace argilla\modules\paymentSystem\abstracts;

use argilla\modules\paymentSystem\value\FieldList;

interface PaymentSystemInterface
{
  public function getName(): string;

  public function getDescription(): string;

  public function fieldList(): FieldList;

  public function getPaymentServiceFactory(): PaymentServiceFactoryInterface;

  public function getTypeId(): string;

  public function getMerchantId(): string;
}