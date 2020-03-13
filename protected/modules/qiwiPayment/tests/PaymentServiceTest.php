<?php

namespace argilla\modules\qiwiPayment\tests;

use argilla\modules\paymentSystem\abstracts\PaymentInterface;
use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;
use argilla\modules\paymentSystem\components\order\PayableOrder;
use argilla\modules\paymentSystem\value\FieldSchema;
use argilla\modules\paymentSystem\value\PaymentSystem;
use argilla\modules\sberbankPayment\tests\components\SBRFClientMockFactory;
use argilla\order\entity\Order;
use argilla\order\entity\Product;
use PHPUnit\Framework\TestCase;

class PaymentServiceTest extends TestCase
{
  public function testPayOrHold()
  {
    $order = new Order();
    $order->setId('123');

    $product = new Product();
    $product->setId(1);
    $product->setName('test');
    $product->setPrice(3000);
    $product->setCount(3);
    $order->addProduct($product);
    $order->calcSum();

    $payableOrder = new PayableOrder($order);

    $paymentSystem = $this->createPaymentSystem();
    $payment = $this->createPayment($paymentSystem);
    $payment->setOrder($payableOrder);
    $url = $payment->createPaymentUrl();
    $this->assertEquals('sberbankPaymentUrl', $url);

    $paymentSystem = $this->createPaymentSystem();
    $paymentSystem->fieldList()->field('holdMode')->setValue(true);
    $payment = $this->createPayment($paymentSystem);
    $payment->setOrder($payableOrder);
    $url = $payment->createPaymentUrl();
    $this->assertEquals('sberbankPaymentUrlWithHold', $url);
  }

  private function createPaymentSystem(): PaymentSystemInterface
  {
    $paymentSystem = new PaymentSystem();
    $paymentSystem->setName('sberbank');
    $paymentSystem->setDescription('sberbank');
    $paymentSystem->setActive(1);
    $paymentSystem->setTypeId(1);

    $paymentSystem->fieldList()->append((new FieldSchema)->setName('login')->setValue('test'));
    $paymentSystem->fieldList()->append((new FieldSchema)->setName('password')->setValue('pass'));
    $paymentSystem->fieldList()->append((new FieldSchema)->setName('holdMode')->setValue(false));

    return $paymentSystem;
  }

  private function createPayment(PaymentSystemInterface $paymentSystem): PaymentInterface
  {
    $payment = new Payment($paymentSystem);

    $reflectionApi = new \ReflectionProperty($payment, 'api');
    $reflectionApi->setAccessible(true);
    $api = $reflectionApi->getValue($payment);

    $reflectionClient = new \ReflectionProperty($api, 'client');
    $reflectionClient->setAccessible(true);

    $mockFactory = new SBRFClientMockFactory($this);
    $reflectionClient->setValue($api, $mockFactory->createSBRFClient());

    return $payment;
  }

}
