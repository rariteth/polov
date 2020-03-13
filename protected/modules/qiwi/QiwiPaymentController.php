<?php

namespace argilla\modules\qiwi;

use argilla\core\logger\Logger;
use argilla\ext\retailCrm\components\api\RetailCrmApi;
use argilla\order\entity\Payment;
use argilla\order\repository\OrderRepository;
use Yii, CController, Arr;
use Exception, RuntimeException, WarningException;

Yii::import('share.helpers.Arr');
Yii::import('share.exception.Http404Exception');
Yii::import('share.exception.WarningException');

class QiwiPaymentController extends CController
{
  /** @var Logger */
  private $logger;

  /**
   * @throws \CException
   */
  public function init()
  {
    parent::init();
    $this->logger = new Logger('qiwi_payment.log');
  }

  public function actionResult()
  {
    $this->traceData();

    $httpHeaders = $this->getAllHeaders();
    $response = json_decode(Yii::app()->request->getRawBody(), true);

    try
    {
      if( $payment = Arr::get($response, 'payment') ) // оплата
      {
        $this->checkPayment($response, $httpHeaders);
        $this->logger->log('Успещная обработка платежа '.$payment['paymentId']);
      }
      else if( $bill = Arr::get($response, 'bill') ) // данные по счету
      {
        $this->checkBill($response, $httpHeaders);
        $this->logger->log('Успещная обработка счета '.$bill['billId']);
      }
      else if( $capture = Arr::get($response, 'capture') ) // подтверждение платежа
      {
        $this->checkCapture($response, $httpHeaders);
        $this->logger->log('Успещная обработка подтверждения платежа '.$capture['billId']);
      }
      else if( $refund = Arr::get($response, 'refund') ) // отмена платежа или холдирования
      {
        $this->checkRefund($response, $httpHeaders);
        $this->logger->log('Успещная обработка отмены платежа '.$refund['billId']);
      }
      else
      {
        throw new RuntimeException('Не корректные данные ответа сервера');
      }

      $this->responseSuccess();
    }
    catch(WarningException $exception)
    {
      // запишем трайс если он не записан в режиме отладки
      $this->traceData(true);
      $this->logger->error($exception->getMessage());
      $this->responseSuccess();
    }
    catch(Exception $exception)
    {
      // запишем трайс если он не записан в режиме отладки
      $this->traceData(true);
      $this->logger->error($exception->getMessage());
      $this->responseFailed();
    }
  }

  public function actionSuccess()
  {
    $this->traceData();
  }

  /**
   * Обрабобтка плптежа
   * Пример данных:
   * {"payment":{"paymentId":"3185029","type":"PAYMENT","createdDateTime":"2019-09-05T15:29:16+03:00","status":{"value":"SUCCESS","changedDateTime":"2019-09-05T15:29:16+03:00"},"amount":{"value":1.00,"currency":"RUB"},"paymentMethod":{"type":"CARD","maskedPan":"427432******6481","rrn":null,"authCode":null,"type":"CARD"},"customer":{"ip":"195.239.120.34","phone":"0"},"billId":"126","flags":["SALE"]},"type":"PAYMENT","version":"1"}
   * с холдированием
   * "gatewayData":{"type":"ACQUIRING","authCode":"181218"},"flags":[]}
   * без холдирования
   * "flags":["SALE"]
   *
   * @param $response
   * @param $httpHeaders
   *
   * @throws \CException
   * @throws \ErrorException
   */
  private function checkPayment($response, $httpHeaders)
  {
    if( !($sign = Arr::get($httpHeaders, 'Signature')) )
      throw new RuntimeException('Подпись отсутствует!');

    $paymentData = Arr::get($response, 'payment');
    $orderId = Arr::get($paymentData, 'billId');
    $paymentService = new PaymentService();

    $repository = new OrderRepository();
    $paymentService->payerConfigure($repository->getOrderById($orderId));

    if( !$paymentService->checkPaymentSignature($sign, $response) )
      throw new RuntimeException('Подпись не валидна!');

    if( $orderId )
    {

      $payment = $repository->getPayment($orderId);
      $payment->setSystem('qiwi');
      $payment->setPaymentId($paymentData['paymentId']);
      $payment->setDetails(array_merge($payment->getDetails(), $response));
      $repository->updatePayment($payment);
    }
  }

  /**
   * Обработка счета
   *
   * Пример данных:
   * {"bill":{"siteId":"udzbc1-00","billId":"116","amount":{"value":"1.00","currency":"RUB"},"status":{"value":"PAID","changedDateTime":"2019-09-04T15:18:59+03"},"customer":{},"customFields":{"apiClient":"php_sdk","apiClientVersion":"0.1.0"},"comment":"Заказ №116","creationDateTime":"2019-09-04T15:16:37+03","expirationDateTime":"2021-05-04T15:16:36+03"},"version":"1"}
   *
   * с холдированием
   * "customFields":{"AUTH":"true"}
   *
   * @param $response
   * @param $httpHeaders
   *
   * @throws RuntimeException
   * @throws \CException
   * @throws \ErrorException
   */
  private function checkBill($response, $httpHeaders)
  {
    if( !($sign = Arr::get($httpHeaders, 'X-Api-Signature-Sha256')) )
      throw new RuntimeException('Подпись отсутствует!');

    $bill = Arr::get($response, 'bill');
    $orderId = Arr::get($bill, 'billId');
    $paymentService = new PaymentService();

    $repository = new OrderRepository();
    $paymentService->payerConfigure($repository->getOrderById($orderId));

    if( !$paymentService->checkBillSignature($sign, $response) )
      throw new RuntimeException('Подпись не валидна!');

    if( $orderId )
    {
      $payment = $repository->getPayment($orderId);
      $payment->setSystem('qiwi');

      // оплата с включенным холдированием
      if( isset($bill['customFields']) && strtolower(Arr::get($bill['customFields'], 'AUTH')) == 'true' )
        $payment->setStatus(Payment::STATUS_HOLD);
      else
        $payment->setStatus($bill['status']['value']);

      $payment->setAmount($bill['amount']['value']);
      $payment->setDetails(array_merge($payment->getDetails(), $response));
      $payment->setPaidAt(\DateTime::createFromFormat(DATE_ATOM, $payment->getDetails()['bill']['status']['changedDateTime']));
      $payment->setComment($this->createComment($payment));
      $repository->updatePayment($payment);

      // Преобразуем исключения в WarningException, что бы отдать корректный ответ платежной системе, а ошибки записать в лог
      try
      {
        $retailCrmApi = new RetailCrmApi(false, false);
        $order = Arr::reset($retailCrmApi->getOrders(['externalIds' => [$orderId]]));
        $paymentData = Arr::reset(Arr::get($order, 'payments', []));
        if( $paymentData )
        {
          $retailCrmApi->updatePaymentByExternalId($payment);
        }
        else
        {
          $retailCrmApi->createPayment($payment);
        }
      }
      catch(Exception $exception)
      {
        throw new WarningException($exception->getMessage());
      }
    }
  }

  /**
   * Обрабобтка результата подтверждения платежа
   * Пример данных:
   * {"capture":{"captureId":"1","type":"PAYMENT","createdDateTime":"2019-09-11T16:44:15+03:00","status":{"value":"SUCCESS","changedDateTime":"2019-09-11T16:44:15+03:00"},"amount":{"value":0.00,"currency":"RUB"},"paymentMethod":{"type":"CARD","maskedPan":"430000******0777","rrn":null,"authCode":null,"type":"CARD"},"customer":{"ip":"5.164.24.61","phone":"0"},"gatewayData":{"type":"ACQUIRING","authCode":"181218"},"billId":"152"},"type":"CAPTURE","version":"1"}
   *
   * @param $response
   * @param $httpHeaders
   *
   * @throws WarningException
   * @throws \CException
   * @throws \ErrorException
   */
  private function checkCapture($response, $httpHeaders)
  {
    if( !($sign = Arr::get($httpHeaders, 'Signature')) )
      throw new RuntimeException('Подпись отсутствует!');

    $captureData = Arr::get($response, 'capture');
    $orderId = Arr::get($captureData, 'billId');

    $paymentService = new PaymentService();
    $repository = new OrderRepository();
    $paymentService->payerConfigure($repository->getOrderById($orderId));

    if( !$paymentService->checkCaptureSignature($sign, $response) )
      throw new RuntimeException('Подпись не валидна!');

    if( $orderId )
    {
      $payment = $repository->getPayment($orderId);
      $payment->setDetails(array_merge($payment->getDetails(), $response));
      $payment->setStatus(Payment::STATUS_PAID);
      $payment->setAmount($captureData['amount']['value']);
      $repository->updatePayment($payment);

      // Преобразуем исключения в WarningException, что бы отдать корректный ответ платежной системе, а ошибки записать в лог
      try
      {
        $retailCrmApi = new RetailCrmApi(false, false);
        $retailCrmApi->updatePaymentByExternalId($payment);
      }
      catch(Exception $exception)
      {
        throw new WarningException($exception->getMessage());
      }
    }
  }

  /**
   * @param $response
   * @param $httpHeaders
   *
   * @throws WarningException
   * @throws \CException
   * @throws \ErrorException
   */
  private function checkRefund($response, $httpHeaders)
  {
    if( !($sign = Arr::get($httpHeaders, 'Signature')) )
      throw new RuntimeException('Подпись отсутствует!');

    $refundData = Arr::get($response, 'refund');
    $orderId = Arr::get($refundData, 'billId');
    $repository = new OrderRepository();
    $paymentService = new PaymentService();
    $paymentService->payerConfigure($repository->getOrderById($orderId));

    if( !$paymentService->checkRefundSignature($sign, $response) )
      throw new RuntimeException('Подпись не валидна!');

    if( $orderId )
    {

      $payment = $repository->getPayment($orderId);
      $payment->setDetails(array_merge($payment->getDetails(), $response));
      $payment->setAmount($refundData['amount']['value']);
      $payment->setStatus(Payment::STATUS_REFUND);
      $repository->updatePayment($payment);

      // Преобразуем исключения в WarningException, что бы отдать корректный ответ платежной системе, а ошибки записать в лог
      try
      {
        //$retailCrmApi = new RetailCrmApi(false, false);
        //$retailCrmApi->updatePaymentByExternalId($payment);
      }
      catch(Exception $exception)
      {
        throw new WarningException($exception->getMessage());
      }
    }
  }

  private function traceData($force = false)
  {
    $debug = env('QIWI_DEBUG', false);

    if( $debug || (!$debug && $force) )
      $this->logger->log("uri:".Yii::app()->request->getRequestUri()."\nheader:".print_r($this->getAllHeaders(), true)."\nbody:".Yii::app()->request->getRawBody());
  }

  private function getAllHeaders()
  {
    $headers = [];
    foreach($_SERVER as $name => $value)
    {
      if( substr($name, 0, 5) == 'HTTP_' )
      {
        $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
      }
    }

    return $headers;
  }

  private function responseSuccess()
  {
    header('Content-Type: application/json');
    echo json_encode(['error' => 0]);
    Yii::app()->end();
  }

  private function responseFailed()
  {
    header('Content-Type: application/json');
    echo json_encode(['error' => 1]);
    Yii::app()->end();
  }

  private function createComment(Payment $payment)
  {
    $comment = !empty($payment->getSystem()) ? 'Платежная система '.$payment->getSystem()."\r\n" : '';
    if( $payment->getPaymentId() )
      $comment .= 'paymentId '.$payment->getPaymentId()."\r\n";

    return $comment;
  }
}