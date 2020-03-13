<?php

namespace argilla\modules\sberbankPayment\tests;

use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;
use argilla\modules\paymentSystem\value\FieldSchema;
use argilla\modules\paymentSystem\value\PaymentSystem;
use argilla\modules\sberbankPayment\components\api\ApiConfig;
use argilla\modules\sberbankPayment\components\api\SBRFApi;
use argilla\modules\sberbankPayment\components\ApiFactory;
use PHPUnit\Framework\TestCase;

class ApiFactoryTest extends TestCase
{

  /**
   * @dataProvider configDataProvider
   *
   * @param $holdMode
   * @param $debugMode
   * @param $login
   * @param $password
   */
  public function testCreate($holdMode, $debugMode, $login, $password)
  {
    $paymentSystem = new PaymentSystem();
    $paymentSystem->fieldList()->append((new FieldSchema())
      ->setName('holdMode')
      ->setValue($holdMode));
    $paymentSystem->fieldList()->append((new FieldSchema())
      ->setName('debugMode')
      ->setValue($debugMode));
    $paymentSystem->fieldList()->append((new FieldSchema())
      ->setName('login')
      ->setValue($login));
    $paymentSystem->fieldList()->append((new FieldSchema())
      ->setName('password')
      ->setValue($password));

    $config = $this->createApiAndGetConfig($paymentSystem);

    $this->assertEquals($holdMode, $config->isUseHold());
    $this->assertEquals($debugMode, $config->isDebugMode());
    $this->assertEquals($login, $config->getLogin());
    $this->assertEquals($password, $config->getPassword());
  }

  public function configDataProvider()
  {
    return [
      [true, true, 'login123', 'password123456'],
      [false, false, 'login123', 'password123456'],
      [0, 0, 'log', 'pass123456'],
      [1, 1, 'login123', 'password123456'],
    ];
  }

  private function createApi(PaymentSystemInterface $paymentSystem): SBRFApi
  {
    $api = ApiFactory::create($paymentSystem);
    return $api;
  }

  private function createApiAndGetConfig(PaymentSystemInterface $paymentSystem): ApiConfig
  {
    $api = $this->createApi($paymentSystem);

    $reflection = new \ReflectionProperty($api, 'config');
    $reflection->setAccessible(true);

    return $reflection->getValue($api);
  }

}
