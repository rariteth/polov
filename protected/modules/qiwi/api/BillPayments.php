<?php

namespace argilla\modules\qiwi\api;

use Exception;
use Qiwi\Api\BillPaymentsException;

class BillPayments extends \Qiwi\Api\BillPayments
{
  /**
   * The URL to API.
   * @const string
   */
  const CAPTURE_URI = 'https://api.qiwi.com/partner/payin/v1/sites/{siteId}/payments/{paymentId}/captures/{captureId}';

  /**
   * Creating bill.
   *
   * @param string|number $billId The bill identifier.
   * @param array $params The parameters:
   *                              + amount             {string|number} The amount;
   *                              + currency           {string}        The currency;
   *                              + comment            {string}        The bill comment;
   *                              + expirationDateTime {string}        The bill expiration datetime (ISOstring);
   *                              + phone              {string}        The phone;
   *                              + email              {string}        The email;
   *                              + account            {string}        The account;
   *                              + successUrl         {string}        The success url;
   *                              + customFields       {array}         The bill custom fields.
   *
   * @return array Return result.
   * @throws BillPaymentsException Throw on API return invalid response.
   */
  public function createBillHold($billId, array $params)
  {
    $params = array_replace_recursive(
      [
        'amount' => null,
        'currency' => null,
        'comment' => null,
        'expirationDateTime' => null,
        'phone' => null,
        'email' => null,
        'account' => null,
        'successUrl' => null,
        'customFields' => [
          'apiClient' => CLIENT_NAME,
          'apiClientVersion' => CLIENT_VERSION,
        ],
      ],
      $params
    );

    $finalParams = array_filter(
      [
        'amount' => array_filter(
          [
            'currency' => (string)$params['currency'],
            'value' => $this->normalizeAmount($params['amount']),
          ]
        ),
        'comment' => (string)$params['comment'],
        'expirationDateTime' => (string)$params['expirationDateTime'],
        'customer' => array_filter(
          [
            'phone' => (string)$params['phone'],
            'email' => (string)$params['email'],
            'account' => (string)$params['account'],
          ]
        ),
        'customFields' => array_filter($params['customFields']),
        'paymentFlags' => ["AUTH"] // Добавляется флаг холдирования, в документации API не описан
      ]
    );

    $bill = $this->requestBuilder(
      $billId,
      self::PUT,
      $finalParams
    );
    if( false === empty($bill['payUrl']) && false === empty($params['successUrl']) )
    {
      $bill['payUrl'] = $this->getPayUrl($bill, $params['successUrl']);
    }

    return $bill;
  }

  /**
   * Подтвердить операцию.
   * Используя номер операции (paymentId), можно произвести caprture - подтверждение операции.
   * Структура запроса:
   * PUT запрос c пустым телом на
   * https://api.qiwi.com/partner/payin/v1/sites/<siteId>/payments/<paymentId>/captures/<captureId>
   * где,
   * <siteId> - уникальный ID ТСП, можно увидеть в ответе на запрос хлорирования средств
   * <paymentId> - ID операции, string, уникальный идентификатор платежа, получается в серверном уведомлении
   * <captureId> - ID подтверждения, string, уникальный идентификатор на стороне ТСП, ТСП указывает его самостоятельно
   *
   * @param $paymentId
   * @param $siteId
   * @param $captureId
   *
   * @return bool|mixed
   * @throws BillPaymentsException
   */
  public function capturePayment($paymentId, $siteId, $captureId)
  {
    $this->internalCurl->reset();
    foreach($this->options as $option => $value)
    {
      $this->internalCurl->setOpt($option, $value);
    }

    $url = strtr(self::CAPTURE_URI, [
        '{paymentId}' => $paymentId,
        '{siteId}' => $siteId,
        '{captureId}' => $captureId]
    );

    $this->internalCurl->setHeader('Accept', 'application/json');
    $this->internalCurl->setHeader('Authorization', 'Bearer '.$this->secretKey);
    $this->internalCurl->setHeader('Content-Type', 'application/json;charset=UTF-8');
    $this->internalCurl->put($url, '{}', true);


    if( true === $this->internalCurl->error )
    {
      throw new BillPaymentsException(clone $this->internalCurl);
    }

    if( false === empty($this->internalCurl->response) )
    {
      return @json_decode($this->internalCurl->response, true);
    }

    return true;
  }

  public function checkPaymentSignature($signature, $response, $secret)
  {
    //payment.paymentId|payment.createdDateTime|payment.amount.value
    $processedNotificationData = [
      'payment.paymentId' => (string)$response['payment']['paymentId'],
      'payment.createdDateTime' => (string)$response['payment']['createdDateTime'],
      'payment.amount.value' => $this->normalizeAmount($response['payment']['amount']['value']),
    ];

    $processedNotificationDataKeys = join(self::VALUE_SEPARATOR, $processedNotificationData);
    $hash = hash_hmac(self::DEFAULT_ALGORITHM, $processedNotificationDataKeys, $secret);

    return $hash === $signature;
  }

  public function checkCaptureSignature($signature, $response, $secret)
  {
    //capture.captureId|capture.createdDateTime|capture.amount.value
    $processedNotificationData = [
      'capture.captureId' => (string)$response['capture']['captureId'],
      'capture.createdDateTime' => (string)$response['capture']['createdDateTime'],
      'capture.amount.value' => $this->normalizeAmount($response['capture']['amount']['value']),
    ];

    $processedNotificationDataKeys = join(self::VALUE_SEPARATOR, $processedNotificationData);
    $hash = hash_hmac(self::DEFAULT_ALGORITHM, $processedNotificationDataKeys, $secret);

    return $hash === $signature;
  }

  public function checkRefundSignature($signature, $response, $secret)
  {
    //refund.refundId|refund.createdDateTime|refund.amount.value
    $processedNotificationData = [
      'refund.paymentId' => (string)$response['refund']['refundId'],
      'refund.createdDateTime' => (string)$response['refund']['createdDateTime'],
      'refund.amount.value' => $this->normalizeAmount($response['refund']['amount']['value']),
    ];

    $processedNotificationDataKeys = join(self::VALUE_SEPARATOR, $processedNotificationData);
    $hash = hash_hmac(self::DEFAULT_ALGORITHM, $processedNotificationDataKeys, $secret);

    return $hash === $signature;
  }

  public function setApiKey($secretKey)
  {
    $this->secretKey = $secretKey;
  }
}