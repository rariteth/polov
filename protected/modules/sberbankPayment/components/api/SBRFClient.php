<?php

namespace argilla\modules\sberbankPayment\components\api;

use argilla\modules\paymentSystem\abstracts\order\MoneyInterface;
use argilla\modules\paymentSystem\components\Money;
use argilla\modules\sberbankPayment\components\SBRFException;
use WsdlToPhp\WsSecurity\WsSecurity;
use SoapClient;

/**
 * Class SBRFClient
 * @link https://developer.sberbank.ru/doc/v1/acquiring/webservice-requests1pay
 */
class SBRFClient extends SoapClient
{
  /**
   * @var ApiConfig
   */
  private $config;

  public function configure(ApiConfig $config)
  {
    $this->config = $config;
    $soapHeader = WsSecurity::createWsSecuritySoapHeader($this->config->getLogin(), $this->config->getPassword());
    $this->__setSoapHeaders($soapHeader);
  }

  /**
   * @param string $orderId
   * @param Money $orderSum
   * @param OrderBundle $orderBundle
   *
   * @return Order
   * @throws SBRFException
   */
  public function registerOrder($orderId, MoneyInterface $orderSum, $orderBundle = null)
  {
    $parameters = [
      'merchantOrderNumber' => $orderId,
      'amount' => $orderSum->getMinimalUnit(),
      'currency' => $orderSum->getCurrency()->getName(),
      'returnUrl' => $this->config->getReturnUrl(),
    ];

    if( $failUrl = $this->config->getFailUrl() )
      $parameters['failUrl'] = $failUrl;

    if( $description = $this->config->getDescriptionTemplate($orderId))
      $parameters['description'] = $description;

    if( !is_null($orderBundle) )
      $parameters['orderBundle'] = $orderBundle->toArray();

    $result = parent::registerOrder($parameters);

    $this->checkResult($result);

    return Order::createFromStd($result);
  }

  public function registerOrderPreAuth($orderId, MoneyInterface $paymentAmount, $orderBundle = null)
  {
    $parameters = [
      'merchantOrderNumber' => $orderId,
      'amount' => $paymentAmount->getMinimalUnit(),
      'currency' => $paymentAmount->getCurrency()->getName(),
      'returnUrl' => $this->config->getReturnUrl(),
    ];

    if( $failUrl = $this->config->getFailUrl() )
      $parameters['failUrl'] = $failUrl;

    if( $description = $this->config->getDescriptionTemplate($orderId))
      $parameters['description'] = $description;

    if( !is_null($orderBundle) )
      $parameters['orderBundle'] = $orderBundle->toArray();

    $result = parent::registerOrderPreAuth($parameters);

    $this->checkResult($result);

    return Order::createFromStd($result);
  }

  /**
   * @param $orderId
   *
   * @return OrderInfo
   * @throws \Exception
   */
  public function getOrderStatus($orderId)
  {
    $parameters = [
      'orderId' => $orderId
    ];

    $result = parent::getOrderStatus($parameters);
    $this->checkResult($result);

    return OrderInfo::createFromStd($result);
  }

  public function depositOrder(string $orderId, MoneyInterface $paymentAmount)
  {
    $parameters = [
      'orderId' => $orderId,
      'depositAmount' => $paymentAmount->getMinimalUnit(),
    ];

    $result = parent::depositOrder($parameters);

    $this->checkResult($result);
  }

  public function refundOrder(string $orderId, MoneyInterface $paymentAmount)
  {
    $parameters = [
      'orderId' => $orderId,
      'refundAmount' => $paymentAmount->getMinimalUnit(),
    ];

    $result = parent::refundOrder($parameters);

    $this->checkResult($result);
  }

  private function checkResult(\stdClass $result)
  {
    if( $result->errorCode !== 0  )
      throw new SBRFException($result->errorMessage, $result->errorCode);
  }
}