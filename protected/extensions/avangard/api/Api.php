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
    $this->client = new Client($this->config->getWsdlUrl(),  ['trace' => 1]);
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

  public function getInfo($ticket)
  {
    $parameters = [
      'ticket' => $ticket,
      'shop_id' => $this->config->getShopId(),
      'shop_passwd' => $this->config->getPassword(),
      'version' => 4
    ];
    $xml = $this->createXml('get_order_info', $parameters);

    return $this->client->getOrderInfoByTicket($xml);
  }

  private function getTicket(Order $order)
  {
    $orderId = 2;
    $requiredParameters = [
      'shop_id' => $this->config->getShopId(),
      'shop_passwd' => $this->config->getPassword(),
      'order_number' => $orderId,
      'amount' => 100, // перевод в копейки
      'order_description' => 'Оплата заказа '.$orderId,
      'language' => $this->config->getLanguage(),
      'back_url' => $this->config->getBackUrl(),
    ];

    $otherParameters = [
/*      'back_url_ok' => '',
      'back_url_fail' => '',*/
    ];

    $parameters = array_merge($requiredParameters, $otherParameters);
    $arrayResponse = $this->client->registerOrder($this->createXml('new_order', $parameters));
    return $arrayResponse['ticket'];
  }

  private function createXml($baseElement, $parameters)
  {
    $xmlWriter = new \XMLWriter();
    $xmlWriter->openMemory();
    $xmlWriter->writeRaw('<?xml version="1.0" encoding="utf-8"?>');
    $xmlWriter->startElement($baseElement);
    foreach($parameters as $element => $value)
    {
      $xmlWriter->writeElement($element, $value);
    }
    $xmlWriter->endElement();
    $xml = $xmlWriter->flush();

    return $xml;
  }

  private function createUrl($ticket)
  {
    return $this->config->getPayUrl().'?ticket='.$ticket;
  }
}