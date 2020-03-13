<?php

namespace argilla\modules\sberbankPayment;

use argilla\core\logger\DummyLogger;
use argilla\core\logger\ILogger;
use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;
use argilla\modules\paymentSystem\abstracts\PaymentServiceInterface;
use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;
use argilla\modules\sberbankPayment\components\api\SBRFApi;
use argilla\modules\sberbankPayment\components\ApiFactory;

class PaymentService implements PaymentServiceInterface
{
  /** @var PayableOrderInterface */
  protected $order;

  protected $paymentSystem;

  /** @var SBRFApi */
  protected $api;

  protected $logger;

  public function __construct(PaymentSystemInterface $paymentSystem)
  {
    $this->paymentSystem = $paymentSystem;
    $this->api = ApiFactory::create($paymentSystem);
    $this->logger = new DummyLogger();
  }

  public function setOrder(PayableOrderInterface $order)
  {
    $this->order = $order;
  }

  public function setLogger(ILogger $logger)
  {
    $this->logger = $logger;
  }

  public function createPaymentUrl(): ?string
  {
    $sberbankOrder = $this->api->registerOrder($this->order);
    $this->order->setPaymentSystemOrderId($sberbankOrder->getId());
    $this->order->getPayment()->invoice();

   $this->log('Создан платежный урл');

    return $sberbankOrder->getFormUrl();
  }

  public function captureHold(): void
  {
    $this->api->capturePayment($this->order);
    $this->log('Запрос на захват холда');
  }

  public function refund(): void
  {
    $this->api->refund($this->order);
    $this->log('Запрос на возврат холда');
  }

  public function getOrderInfo()
  {
    return $this->api->getOrderInfo($this->order->getPaymentSystemOrderId());
  }

  private function log($message)
  {
    $this->logger->log($message.' orderId = '.$this->order->getSiteOrderId());
  }
}