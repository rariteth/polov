<?php

namespace argilla\modules\sberbankPayment\tests\components;

use argilla\modules\paymentSystem\abstracts\order\MoneyInterface;
use argilla\modules\sberbankPayment\components\api\Order;
use argilla\modules\sberbankPayment\components\api\OrderInfo;
use argilla\modules\sberbankPayment\components\api\SBRFClient;
use PHPUnit\Framework\TestCase;

class SBRFClientMockFactory
{
  private $obj;

  private $captureHoldData;

  private $orderInfo;

  public function __construct(TestCase $obj)
  {
    $this->obj = $obj;
    $this->captureHoldData = null;
  }

  public function createSBRFClient()
  {
    $client = $this->obj->getMockBuilder(SBRFClient::class)
      ->disableOriginalConstructor()
      ->setMethods(['registerOrder', 'registerOrderPreAuth', 'depositOrder', 'getOrderStatus'])->getMock();

    $returnedOrder = Order::createFromStd(json_decode('{"orderId":"1","formUrl":"sberbankPaymentUrl"}'));
    $client->method('registerOrder')->will(
      $this->obj->returnValue($returnedOrder)
    );

    $returnedPreauthOrder = Order::createFromStd(json_decode('{"orderId":"1","formUrl":"sberbankPaymentUrlWithHold"}'));
    $client->method('registerOrderPreAuth')->will(
      $this->obj->returnValue($returnedPreauthOrder)
    );

    $client->method('depositOrder')->willReturnCallback(function (string $orderId, MoneyInterface $paymentAmount){
      $this->captureHoldData = [
        $orderId,
        $paymentAmount->getMinimalUnit()
      ];
    });

    $client->method('getOrderStatus')->willReturnCallback(function ($id) {
      return $this->orderInfo;
    });

    return $client;
  }

  public function getCaptureHoldData()
  {
    return $this->captureHoldData;
  }

  public function setOrderInfo(OrderInfo $info)
  {
    $this->orderInfo = $info;
  }
}