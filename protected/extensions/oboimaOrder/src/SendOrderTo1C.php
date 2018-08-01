<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\oboimaOrder;

use SoapClient, SoapVar;

class SendOrderTo1C
{
  public function send($order)
  {
    $config = new Soap1CConfig();

    $client = new SoapClient1C($config->getSoupUrl(),
      [
        "login" => $config->getLogin(),       // Имя пользователя 1С
        "password" => $config->getPassword(),    // Пароль пользователя 1С
        "cache_wsdl" => WSDL_CACHE_NONE,
        //"trace" => 1
      ]);

    $orderSoapVar = new SoapVar($order, SOAP_ENC_OBJECT, "Order", "http://www.order-package.org");
    //$response = $client->CreateOrder(["Order" => $orderSoapVar]);

    $e = 4;
    //        die(var_export($response->return,1));

  }
}