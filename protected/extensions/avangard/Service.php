<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\avangard;
use argilla\ext\avangard\api\Api;
use argilla\order\domains\Order;

class Service
{
  private $api;

  public function __construct()
  {
    $this->api = new Api();
  }

  public function getPaymentUrl(Order $order)
  {
    return $this->api->createPaymentUrl($order);
  }
}