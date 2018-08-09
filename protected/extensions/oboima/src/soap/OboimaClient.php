<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace oboima\soap;

use oboima\dto\DTOFactory;

use oboima\dto\response\CreateOrderResponse;
use argilla\order\domains\Order;
use SoapClient;
use SoapVar;

class OboimaClient extends SoapClient
{
  /**
   * @var DTOFactory
   */
  private $factory;

  /**
   * @var SoapConfig
   */
  private $config;

  /**
   * @var SoapClient
   */
  private $soapClient;

  public function __construct(SoapConfig $config)
  {
    $this->config = $config;
    $this->factory = new DTOFactory();
    $this->soapClient = new SoapClient($this->config->getSoupUrl(), [
      "login" => $config->getLogin(),           // Имя пользователя 1С
      "password" => $config->getPassword(),    // Пароль пользователя 1С
      "cache_wsdl" => WSDL_CACHE_NONE,
      //"trace" => 1
    ]);
  }

  /**
   * @param Order $order
   *
   * @return string orderId
   */
  public function createOrder(Order $order)
  {
    $soapOrder = new SoapVar($this->factory->createOrder($order), SOAP_ENC_OBJECT, "Order", "http://www.order-package.org");
    /** @var CreateOrderResponse $response */
    $response = $this->soapClient->CreateOrder(["Order" => $soapOrder]);
    //$response = new CreateOrderResponse();

    return $response->return;
  }

  public function getPrintForm()
  {
    try
    {
      $response = $this->soapClient->ReturnContractPrintForm(['order_guid' => 'HT000000014']);
    }
    catch(\Exception $e)
    {
      $debugInfo = SoapClient::__getLastRequest();
    }
    $e = 2;
  }
}