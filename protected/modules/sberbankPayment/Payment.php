<?php
namespace argilla\modules\sberbankPayment;

use argilla\core\logger\DummyLogger;
use argilla\core\logger\ILogger;
use argilla\modules\paymentSystem\abstracts\order\PayableOrderInterface;
use argilla\modules\paymentSystem\abstracts\PaymentInterface;
use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;
use argilla\modules\sberbankPayment\components\api\SBRFApi;
use argilla\modules\sberbankPayment\components\ApiFactory;

class Payment implements PaymentInterface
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

  public function setLogger(ILogger $logger)
  {
    $this->logger = $logger;
  }

  public function setOrder(PayableOrderInterface $order)
  {
    $this->order = $order;
  }

  public function waitPayment(): void
  {

  }

  public function pay(): void
  {
    $this->order->getPayment()->pay();
    $this->log('Устанолен статус оплачен');
  }

  public function hold(): void
  {
    $this->order->getPayment()->hold();
    $this->log('Устанолен статус холд');
  }

  public function refund(): void
  {
    $this->order->getPayment()->refund();
    $this->log('Устанолен статус возврат');
  }

  private function log($message)
  {
    $this->logger->log($message.' orderId = '.$this->order->getSiteOrderId());
  }
}