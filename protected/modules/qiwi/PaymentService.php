<?php

namespace argilla\modules\qiwi;

use argilla\core\payment\PaymentServiceInterface;
use argilla\modules\remainder\models\Warehouse;
use argilla\order\entity\Order;
use argilla\modules\qiwi\api\BillPayments;
use argilla\order\entity\Payment;
use argilla\order\interfaces\PickpointManagerInterface;
use Merchant;
use Yii, LogService;
use DateTime, DateInterval;

Yii::import('share.components.LogService');

class PaymentService implements PaymentServiceInterface
{
  /** @var LogService */
  private $logger;

  /** @var BillPayments */
  private $api;

  /** @var Config */
  private $config;

  /**
   * PaymentService constructor.
   * @throws \CException
   * @throws \ErrorException
   */
  public function __construct()
  {
    $this->config = new Config();
    $this->logger = new LogService('qiwi.log');
    $this->api = new BillPayments($this->config->getApiKey());
  }

  public function payerConfigure(Order $order)
  {
    $pickpointId = $order->getDelivery()->getPickpointId();

    /** @var Warehouse|null $pickpoint */
    if( $pickpoint = Warehouse::model()->findByPk($pickpointId) )
    {
      if( $merchant = Merchant::model()->findByPk($pickpoint->merchant_id) )
      {
        $this->api->setApiKey($merchant->decryptedApiKey);
        $this->config->setApiKey($merchant->decryptedApiKey);
        $this->config->setSiteId($merchant->shop_id);
      }
      else
      {
        $this->api->setApiKey(null);
        $this->config->setApiKey(null);
        $this->config->setSiteId(null);
        $order->getPayment()->setStatus(Payment::STATUS_ERROR);
        $order->getPayment()->setComment('Ошибка не найден платильщик с merchant_id = '.$pickpoint->merchant_id.' paickpoint = '.$pickpointId);
      }
    }
    else
    {
      $this->api->setApiKey(null);
      $this->config->setApiKey(null);
      $this->config->setSiteId(null);
      $order->getPayment()->setStatus(Payment::STATUS_ERROR);
      $order->getPayment()->setComment('Ошибка! Не выбран pickpoint');
    }
  }

  /**
   * @param Order $order
   *
   * @return null
   * @throws \Exception
   */
  public function getPaymentUrl(Order $order): ?string
  {
    if( !$order->getPayment()->isEPay() )
      return null;

    return $this->createBill($order);
    //return $this->createPaymentForm($order);
  }

  public function capturePayment(Order $order)
  {
    $result = null;

    try
    {
      $result = $this->api->capturePayment($order->getPayment()->getPaymentId(), $this->config->getSiteId(), 1);
    }
    catch(\Exception $e)
    {
      $this->logger->error($e->getMessage());
    }

    return $result;
  }

  /**
   * @param Order $order
   *
   * @return array|bool
   */
  public function refund(Order $order)
  {
    $result = null;

    try
    {
      $result = $this->api->refund($order->getId(), 1, $order->getPayment()->getAmount());
    }
    catch(\Exception $e)
    {
      $this->logger->error($e->getMessage());
    }

    return $result;
  }

  /**
   * @param $orderId
   *
   * @return array
   * @throws \Qiwi\Api\BillPaymentsException
   */
  public function getBillInfo($orderId)
  {
    $result = $this->api->getBillInfo($orderId);

    return $result;
  }

  public function checkBillSignature($signature, $response)
  {
    /** @var BillPayments $billPayments */
    return $this->api->checkNotificationSignature(
      $signature, $response, $this->config->getApiKey()
    );
  }

  public function checkCaptureSignature($signature, $response)
  {
    return $this->api->checkCaptureSignature($signature, $response, $this->config->getApiKey());
  }

  public function checkPaymentSignature($signature, $response)
  {
    return $this->api->checkPaymentSignature($signature, $response, $this->config->getApiKey());
  }

  public function checkRefundSignature($signature, $response)
  {
    return $this->api->checkRefundSignature($signature, $response, $this->config->getApiKey());
  }

  /**
   * @param Order $order
   *
   * @return null
   * @throws \Exception
   */
  private function createBill(Order $order)
  {
    $url = null;

    $params = [
      'amount' => $order->getTotalSum(),
      'currency' => $this->config->getCurrency(),
      'comment' => 'Заказ '.$order->getId(),
      'expirationDateTime' => $this->api->getLifetimeByDay(10),
    ];

    try
    {
      if( $this->config->isUseHold() )
        $bill = $this->api->createBillHold($order->getId(), $params);
      else
        $bill = $this->api->createBill($order->getId(), $params);

      $url = $bill['payUrl'];
    }
    catch(\Exception $e)
    {
      $this->logger->error($e->getMessage());
    }

    return $url;
  }

  //В формах пока не доделано холдирование
  private function createPaymentForm(Order $order)
  {
    $url = null;

    $params = [
      'publicKey' => $this->config->getApiKey(),
      'billId' => $order->getId(),
      'amount' => $order->getTotalSum(),
      //'currency' => $this->config->getCurrency(),
      'comment' => 'Заказ '.$order->getId(),
      'lifetime' => $this->api->getLifetimeByDay(10),
      'successUrl' => urlencode($this->config->getSuccessUrl())
    ];

    try
    {
      $url = $this->api->createPaymentForm($params);
    }
    catch(\Exception $e)
    {
      $this->logger->error($e->getMessage());
    }

    return $url;
  }
}