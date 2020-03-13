<?php
namespace argilla\modules\rbkMoney\api;

use argilla\modules\rbkMoney\api\elements\InvoiceRequest;
use argilla\order\entity\Order;
use Guzzle\Http\Client;

class RbkMoneyApi
{
  /** @var Config  */
  private $config;

  public function __construct()
  {
    $this->config = new Config();
  }

  public function createInvoice(Order $order)
  {
    $client = new Client();

    $invoiceRequest = new InvoiceRequest();
    $invoiceRequest->setUpByConfig($this->config);
    $invoiceRequest->setUpCartByOrder($order);

    $request = $client->createRequest('POST', 'https://api.rbk.money/v1/processing/invoices',
      $this->createRequestHeader($this->config->getApiKey()),
      json_encode($invoiceRequest)
    );

    $response = $request->send();
  }

  function createRequestHeader($apiKey)
  {
    $headers = [];
    $headers[] = 'X-Request-ID: ' . uniqid();
    $headers[] = 'Authorization: Bearer ' . $apiKey;
    $headers[] = 'Content-type: application/json; charset=utf-8';
    $headers[] = 'Accept: application/json';
    return $headers;
  }
}