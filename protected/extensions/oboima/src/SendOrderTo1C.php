<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace oboima;

use oboima\soap\SoapConfig;
use oboima\soap\OboimaClient;
use argilla\order\domains\Order;

class SendOrderTo1C
{
  private $client;

  public function __construct()
  {
    $config = new SoapConfig();
    $this->client = new OboimaClient($config);
  }

  public function send(Order $order)
  {
    return $this->client->createOrder($order);
  }
}