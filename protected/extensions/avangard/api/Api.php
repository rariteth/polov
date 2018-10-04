<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\avangard\api;

use argilla\order\domains\Order;

class Api
{
  private $client;

  private $config;

  public function __construct()
  {
    $this->config = new Config();
    $this->client = new Client($this->config->getWsdlUrl());
  }

  /**
   * @param Order $order
   *
   * @return string
   */
  public function createPaymentUrl(Order $order)
  {
    $ticket = $this->getTicket($order);

    return $this->createUrl($ticket);
  }

  private function getTicket(Order $order)
  {
    $requiredParameters = [
      'shop_id' => $this->config->getShopId(),
      'shop_passwd' => $this->config->getPassword(),
      'order_number' => 1,
      'amount' => 100, // перевод в копейки
      'order_description' => '',
      'language' => $this->config->getLanguage(),
      'back_url' => $this->config->getBackUrl(),
    ];

    $otherParameters = [
/*      'back_url_ok' => '',
      'back_url_fail' => '',*/
    ];

    return $this->client->registerOrderAndGetTicket(array_merge($requiredParameters, $otherParameters));
  }

  private function createUrl($ticket)
  {
    return $this->config->getPayUrl().'?ticket='.$ticket;
  }
}