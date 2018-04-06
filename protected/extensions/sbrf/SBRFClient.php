<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\sbrf;
use WsdlToPhp\WsSecurity\WsSecurity;

use SoapClient;

/**
 * Class SBRFClient
 * @package argilla\ext\sbrf
 */
class SBRFClient extends SoapClient
{
  const URL_WSDL = 'https://3dsec.sberbank.ru/payment/webservices/merchant-ws?wsdl';

  /**
   * @var Config
   */
  private $config;

  public function __construct($wsdl = self::URL_WSDL, $options = [])
  {
    parent::__construct($wsdl, $options);

  }

  public function configure(Config $config)
  {
    $this->config = $config;

    $soapHeader = WsSecurity::createWsSecuritySoapHeader($this->config->getLogin(), $this->config->getPassword());
    $this->__setSoapHeaders($soapHeader);
  }

  /**
   * @param string $orderId
   * @param float $orderSum
   * @throws \Exception
   *
   * @return Order
   */
  public function registerOrder($orderId, $orderSum, $products = [])
  {
    $parameters = [
      'merchantOrderNumber' => $orderId,
      'amount' => (int)($orderSum * 100),
      'currency' => $this->config->getCurrency(),
      'returnUrl' => $this->config->getReturnUrl(),
      //'failUrl' => $failUrl,
    ];

    if( $description = $this->config->getDescriptionTemplate($orderId))
      $parameters['description'] = $description;

    if( !empty($products) )
      $parameters['params'] = $products;

    $result = parent::registerOrder($parameters);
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

  private function checkResult(\stdClass $result)
  {
    if( $result->errorCode !== 0  )
      throw new SBRFException($result->errorMessage, $result->errorCode);
  }
}