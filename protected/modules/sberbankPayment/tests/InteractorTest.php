<?php

namespace argilla\modules\sberbankPayment\tests;

use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;
use argilla\modules\paymentSystem\components\order\PayableOrder;
use argilla\modules\paymentSystem\value\FieldSchema;
use argilla\modules\paymentSystem\value\PaymentSystem;
use argilla\modules\sberbankPayment\components\api\OrderInfo;
use argilla\modules\sberbankPayment\components\PayableOrderFactory;
use argilla\modules\sberbankPayment\Interactor;
use argilla\modules\sberbankPayment\PaymentService;
use argilla\modules\sberbankPayment\PaymentServiceFactory;
use argilla\order\entity\Order;
use argilla\order\entity\Payment;
use argilla\order\repository\OrderRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

class InteractorTest extends TestCase
{
  /** @var Interactor */
  private $interactor;

  /** @var Order */
  private $order;

  /** @var Payment */
  private $paymentResult;

  private $payableOrder;

  public function setUp()
  {
    //$this->interactor = new Interactor();

    /** @var MockObject|Interactor interactor */
    $this->interactor = $this->getMockBuilder(Interactor::class)
      ->setMethods(['retailCrmUpdate'])
      ->disableOriginalConstructor()
      ->getMock();

    $reflectionOrderRepository = new \ReflectionProperty($this->interactor, 'orderRepository');
    $reflectionOrderRepository->setAccessible(true);

    $orderRepository = $this->getMockBuilder(OrderRepository::class)
      ->setMethods(['getOrderById', 'updatePayment'])
      ->disableOriginalConstructor()
      ->getMock();

    $orderRepository->method('getOrderById')
      ->willReturnCallback(function ($id) {
        return $this->order;
      });

    $orderRepository->method('updatePayment')
      ->willReturnCallback(function (Payment $payment) {
        $this->paymentResult = $payment;
      });

    //$this->interactor->orderRepository = $orderRepository;

    $reflectionOrderRepository->setValue($this->interactor, $orderRepository);

    $reflectionPayableOrderFactory = new \ReflectionProperty($this->interactor, 'payableOrderFactory');
    $reflectionPayableOrderFactory->setAccessible(true);

    $payableOrderFactory = $this->getMockBuilder(PayableOrderFactory::class)
      ->setMethods(['buildPayableOrderByPaymentSystemOrderId'])
      ->getMock();

    $payableOrderFactory->method('buildPayableOrderByPaymentSystemOrderId')
      ->willReturnCallback(function ($id) {
        return $this->payableOrder;
      });


    //$this->interactor->payableOrderFactory = $payableOrderFactory;
    $reflectionPayableOrderFactory->setValue($this->interactor, $payableOrderFactory);


    $this->interactor->method('retailCrmUpdate')
      ->willReturn(0);
  }

  public function testProcessPaymentsSystemCallback()
  {
    $orderInfo = $this->getOrderInfoWithStatus(1);

    $order = new Order();
    $order->setId(1932);
    $order->getPayment()->setStatus(Payment::STATUS_NO_PAID);
    $order->getPayment()->setPaymentSystem($this->createPaymentSystem($orderInfo), $order);

    $this->order = $order;

    // Успешнвй платеж с холдом
    [$paymentSystemOrderId, $siteOrderId, $operation, $status] = [
      'c112553-c430-793a-8aba-37665e235',
      1932,
      'approved',
      1
    ];

    $this->assertNotEquals(Payment::STATUS_HOLD, $order->getPayment()->getStatus());
    //$this->assertNull($this->paymentResult);

    $this->interactor->processPaymentsSystemCallback($paymentSystemOrderId, $siteOrderId, $operation, $status);

    $this->assertEquals(Payment::STATUS_HOLD, $order->getPayment()->getStatus());
    //$this->assertEquals(Payment::STATUS_HOLD, $this->paymentResult->getStatus());
  }

  public function testProcessPaymentsSystemCallbackHold()
  {
    $orderInfo = $this->getOrderInfoWithStatus(1);

    $order = new Order();
    $order->setId(1932);
    $order->getPayment()->setStatus(Payment::STATUS_NO_PAID);
    $order->getPayment()->setPaymentSystem($this->createPaymentSystem($orderInfo), $order);

    $this->order = $order;

    // Успешнвй платеж с холдом
    [$paymentSystemOrderId, $siteOrderId, $operation, $status] = [
      'c112553-c430-793a-8aba-37665e235',
      1932,
      'approved',
      1
    ];

    $this->assertNotEquals(Payment::STATUS_HOLD, $order->getPayment()->getStatus());
    $this->interactor->processPaymentsSystemCallback($paymentSystemOrderId, $siteOrderId, $operation, $status);
    $this->assertEquals(Payment::STATUS_HOLD, $order->getPayment()->getStatus());
  }

  public function testProcessPaymentsSystemCallbackRefund()
  {
    $orderInfo = $this->getOrderInfoWithStatus(4);

    $order = new Order();
    $order->setId(1932);
    $order->getPayment()->setStatus(Payment::STATUS_NO_PAID);
    $order->getPayment()->setPaymentSystem($this->createPaymentSystem($orderInfo), $order);

    $this->order = $order;

    // Успешнвй платеж с холдом
    [$paymentSystemOrderId, $siteOrderId, $operation, $status] = [
      'c112553-c430-793a-8aba-37665e235',
      1932,
      'approved',
      1
    ];

    $this->assertNotEquals(Payment::STATUS_REFUND, $order->getPayment()->getStatus());
    $this->interactor->processPaymentsSystemCallback($paymentSystemOrderId, $siteOrderId, $operation, $status);
    $this->assertEquals(Payment::STATUS_REFUND, $order->getPayment()->getStatus());
  }

  public function testProcessPaymentsSystemCallbackNoPayed()
  {
    $orderInfo = $this->getOrderInfoWithStatus(0);

    $order = new Order();
    $order->setId(1932);
    $order->getPayment()->setStatus(Payment::STATUS_NO_PAID);
    $order->getPayment()->setPaymentSystem($this->createPaymentSystem($orderInfo), $order);

    $this->order = $order;

    // Успешнвй платеж с холдом
    [$paymentSystemOrderId, $siteOrderId, $operation, $status] = [
      'c112553-c430-793a-8aba-37665e235',
      1932,
      'approved',
      1
    ];

    $this->assertEquals(Payment::STATUS_NO_PAID, $order->getPayment()->getStatus());
    $this->interactor->processPaymentsSystemCallback($paymentSystemOrderId, $siteOrderId, $operation, $status);
    $this->assertEquals(Payment::STATUS_NO_PAID, $order->getPayment()->getStatus());
  }


  public function testProcessPaymentsSystemCallbackError()
  {
    $orderInfo = [
      'orderStatus' =>  1,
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

    $order = new Order();
    $order->setId(1932);
    $order->getPayment()->setStatus(Payment::STATUS_NO_PAID);
    $order->getPayment()->setPaymentSystem($this->createPaymentSystem($orderInfo), $order);

    $this->order = $order;

    // Успешнвй платеж с холдом
    [$paymentSystemOrderId, $siteOrderId, $operation, $status] = [
      'c112553-c430-793a-8aba-37665e235',
      1931,
      'approved',
      0
    ];

    $this->assertNotEquals(Payment::STATUS_HOLD, $order->getPayment()->getStatus());
  //  $this->assertNull($this->paymentResult);

    $this->interactor->processPaymentsSystemCallback($paymentSystemOrderId, $siteOrderId, $operation, $status);

//    $this->assertEquals(Payment::STATUS_ERROR, $this->paymentResult->getStatus());
  }

  public function testGetSuccessUrl()
  {
    $paymentSystemOrderId = 'f82d6ad9-ca0f-7d07-a276-f2d55e235a4f';

    $orderId = 55;
    $order = new Order();
    $order->setId($orderId);
    $order->setExternalId($paymentSystemOrderId);

    $this->payableOrder = new PayableOrder($order);
    $successUrl = $this->interactor->getSuccessUrl($paymentSystemOrderId);

    $this->assertContains(\Yii::app()->createUrl('payment/success', ['orderId' => $orderId]), $successUrl);
  }

  public function testFailed()
  {
    $paymentSystemOrderId = '1234567-ca0f-7d07-a276-f2d55e235a4f';

    $orderId = 66;
    $order = new Order();
    $order->setId($orderId);
    $order->setExternalId($paymentSystemOrderId);

    $this->payableOrder = new PayableOrder($order);
    $successUrl = $this->interactor->getFailedUrl($orderId);

    $this->assertContains(\Yii::app()->createUrl('payment/failure', ['orderId' => $orderId]), $successUrl);
  }

  private function createPaymentSystem(array $orderInfo): PaymentSystemInterface
  {
    /** @var PaymentSystemInterface|MockObject $paymentSystem */
    $paymentSystem = $this->getMockBuilder(PaymentSystem::class)
      ->setMethods(['getPaymentServiceFactory'])
      ->getMock();

    $paymentSystem->fieldList()->append((new FieldSchema())->setName('login')->setValue('123'));
    $paymentSystem->fieldList()->append((new FieldSchema())->setName('password')->setValue('123'));
    $paymentSystem->fieldList()->append((new FieldSchema())->setName('holdMode')->setValue('123'));

    $paymentServiceFactory = $this->getMockBuilder(PaymentServiceFactory::class)
      ->setConstructorArgs([$paymentSystem])
      ->setMethods(['createPaymentService'])
      ->getMock();

    $paymentService = $this->getMockBuilder(PaymentService::class)
      ->setConstructorArgs([$paymentSystem])
      ->setMethods(['getOrderInfo'])
      ->getMock();

    $paymentService->method('getOrderInfo')
      ->willReturnCallback(function () use($orderInfo) {
        return OrderInfo::createFromStd(json_decode(json_encode($orderInfo)));
      });

    $paymentServiceFactory->method('createPaymentService')
      ->willReturn($paymentService);

    $paymentSystem->method('getPaymentServiceFactory')->willReturn($paymentServiceFactory);

    return $paymentSystem;
  }

  private function getOrderInfoWithStatus($status)
  {
    $orderInfo = [
      'orderStatus' =>  $status,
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

    return $orderInfo;
  }
}
