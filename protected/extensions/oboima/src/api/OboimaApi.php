<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\api;

use oboima\api\export\soap\OboimaClient;
use oboima\api\export\soap\SoapConfig;
use argilla\order\domains\Order;
use oboima\api\import\ImportOrder;

class OboimaApi
{
  /**
   * @var SoapConfig
   */
  private $soapConfig;

  private $client;

  public function __construct()
  {
    $this->soapConfig = new SoapConfig();
    $this->client = new OboimaClient($this->soapConfig);
  }

  /**
   * @param Order $order
   *
   * @return string
   */
  public function exportOrderTo1C(Order $order)
  {
    $guid = $this->client->exportOrder($order);

    return $guid;
  }

  /**
   * @return \oboima\api\response\XmlResponse
   */
  public function importOrderFrom1C()
  {
    $api = new ImportOrder();
    $response = $api->importOrder();

    return $response;
  }

  /**
   * @param $orderGuid
   * @param $invoicePdfFullPath
   *
   * @return bool|int
   */
  public function importInvoice($orderGuid, $invoicePdfFullPath)
  {
    $pdfData = $this->client->getInvoicePrintForm($orderGuid);

    return file_put_contents($invoicePdfFullPath, $pdfData);
  }
}