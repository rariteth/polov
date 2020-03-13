<?php

namespace argilla\modules\sberbankPayment\components;

use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;
use argilla\modules\sberbankPayment\components\api\ApiConfig;
use argilla\modules\sberbankPayment\components\api\SBRFApi;

class ApiFactory
{
  public static function create(PaymentSystemInterface $paymentSystem): SBRFApi
  {
    $config = new ApiConfig();
    $config->setLogin($paymentSystem->fieldList()->field('login')->getValue());
    $config->setPassword($paymentSystem->fieldList()->field('password')->getValue());
    $config->setHoldMode($paymentSystem->fieldList()->field('holdMode')->getValue(false));

    $field = $paymentSystem->fieldList()->field('debugMode');

    if( !is_null($field) )
      $config->setDebugMode($field->getValue(env('SBERBANK_DEBUG', true)));

    return new SBRFApi($config);
  }
}