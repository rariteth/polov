<?php

namespace argilla\modules\sberbankPayment;

use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;
use argilla\modules\paymentSystem\abstracts\PaymentServiceInterface;
use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;
use argilla\modules\paymentSystem\components\Currency;
use argilla\modules\paymentSystem\value\FieldSchema;
use argilla\modules\paymentSystem\value\PaymentSystem;
use argilla\modules\paymentSystem\components\order\PayableOrder;
use argilla\modules\sberbankPayment\components\api\OrderInfo;
use argilla\modules\sberbankPayment\tests\components\SBRFClientMockFactory;
use argilla\order\entity\Order;
use argilla\order\entity\Product;
use PHPUnit\Framework\TestCase;

class PaymentServiceTest extends TestCase
{
  private $payableOrder;

  private $sbrfClientMockFactory;

  public function setUp()
  {
    $this->payableOrder = $this->createPayableOrder();
    $this->sbrfClientMockFactory = new SBRFClientMockFactory($this);
  }

  public function testCreatePaymentUrl()
  {
    $paymentSystem = $this->createPaymentSystem();
    $paymentService = $this->createPaymentService($paymentSystem);
    $paymentService->setOrder($this->payableOrder);
    $url = $paymentService->createPaymentUrl();
    $this->assertEquals('sberbankPaymentUrl', $url);

    $paymentSystem = $this->createPaymentSystem();
    $paymentSystem->fieldList()->field('holdMode')->setValue(true);
    $paymentService = $this->createPaymentService($paymentSystem);
    $paymentService->setOrder($this->payableOrder);
    $url = $paymentService->createPaymentUrl();
    $this->assertEquals('sberbankPaymentUrlWithHold', $url);
  }

  public function testCaptureHold()
  {
    $paymentSystem = $this->createPaymentSystem();
    $paymentSystem->fieldList()->field('holdMode')->setValue(true);
    $paymentService = $this->createPaymentService($paymentSystem);

    $paymentService->setOrder($this->payableOrder);

    $this->assertNull($this->sbrfClientMockFactory->getCaptureHoldData());
    $paymentService->captureHold();
    $paymentSystemOrderId = $this->sbrfClientMockFactory->getCaptureHoldData()[0];

    $this->assertEquals('a92f91ca-3620-708d-9fa6-90205e235a4f', $paymentSystemOrderId);
  }

  public function testGetOrderInfo()
  {
    $data = [
      'orderStatus' =>  4,
      'orderNumber' => '1941',
      'pan' => '411111**1111',
      'expiration' => '202412',
      'cardholderName' => 'CARDHOLDER NAME',
      'amount' => 899000,
      'currency' => '643',
      'approvalCode' => '123456',
      'authCode' => 2,
      'ip' => '195.239.120.34',
      'date' => '2020-01-24T10:59:30.160+03:00',
      'actionCodeDescription' => '',
    ];

    $orderInfo = OrderInfo::createFromStd(json_decode(json_encode($data)));

    $paymentSystem = $this->createPaymentSystem();
    $paymentService = $this->createPaymentService($paymentSystem);
    $paymentService->setOrder($this->payableOrder);

    $this->sbrfClientMockFactory->setOrderInfo($orderInfo);
    $resultOrderInfo = $paymentService->getOrderInfo();

    $this->assertEquals($orderInfo, $resultOrderInfo);
  }

  private function createPaymentSystem(): PaymentSystemInterface
  {
    $paymentSystem = new PaymentSystem();
    $paymentSystem->setName('sberbank');
    $paymentSystem->setDescription('sberbank');
    $paymentSystem->setActive(1);
    $paymentSystem->setTypeId(1);

    $paymentSystem->fieldList()->append((new FieldSchema)->setName('login')->setValue('login'));
    $paymentSystem->fieldList()->append((new FieldSchema)->setName('password')->setValue('pass'));
    $paymentSystem->fieldList()->append((new FieldSchema)->setName('holdMode')->setValue(false));

    return $paymentSystem;
  }

  private function createPaymentService(PaymentSystemInterface $paymentSystem): PaymentServiceInterface
  {
    $paymentService = new PaymentService($paymentSystem);

    $reflectionApi = new \ReflectionProperty($paymentService, 'api');
    $reflectionApi->setAccessible(true);
    $api = $reflectionApi->getValue($paymentService);

    $reflectionClient = new \ReflectionProperty($api, 'client');
    $reflectionClient->setAccessible(true);

    $reflectionClient->setValue($api, $this->sbrfClientMockFactory->createSBRFClient());

    return $paymentService;
  }

  private function createPayableOrder(): PayableOrderInterface
  {
    $order = new Order();
    $order->setId('123');
    $order->setExternalId('a92f91ca-3620-708d-9fa6-90205e235a4f');

    $product = new Product();
    $product->setId(1);
    $product->setName('test');
    $product->setPrice(1799);
    $product->setCount(1);
    $order->addProduct($product);
    $order->calcSum();

    $payableOrder = new PayableOrder($order);
    $payableOrder->setCurrency(new Currency('test'));

    return $payableOrder;
  }
}
