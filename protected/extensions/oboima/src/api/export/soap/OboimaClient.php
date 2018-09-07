<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\api\export\soap;

use oboima\api\export\dto\DTOFactory;
use oboima\api\export\dto\response\CreateOrderResponse;
use argilla\order\domains\Order;
use oboima\api\export\dto\response\ReturnInvoicePrintFormResponse;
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
  public function exportOrder(Order $order)
  {
    $soapOrder = new SoapVar($this->factory->createOrder($order), SOAP_ENC_OBJECT, "Order", "http://www.order-package.org");
    /** @var CreateOrderResponse $response */
    $response = $this->soapClient->CreateOrder(["Order" => $soapOrder]);
    
    return $response->return;
  }

  /**
   * @param $orderGuid
   *
   * @return ReturnInvoicePrintFormResponse|null
   */
  public function getInvoicePrintForm($orderGuid)
  {
      /** @var ReturnInvoicePrintFormResponse $response */
      $response = $this->soapClient->ReturnInvoicePrintForm(['order_guid' => $orderGuid]);

      return $response->return ?? null;
  }

  public function markMessageToCustomerAsReaded($messageGuid)
  {
      // $response = callSOAPFunction('MarkMessageToCustomerAsReaded', array('message_guid'=>$guid, 'datetime'=>date('c')));
      return (bool) $this->soapClient->markMessageToCustomerAsReaded(['message_guid' => $messageGuid, 'datetime' => date('c')]);
  }
}