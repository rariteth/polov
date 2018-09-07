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
use oboima\api\import\ImportInvoice;
use oboima\api\import\ImportMessage;
use oboima\api\import\ImportOrder;
use oboima\api\import\ImportToken;
use oboima\api\import\ImportUser;
use \Exception;

class OboimaApi
{
  /**
   * @var SoapConfig
   */
  private $soapConfig;

  private $client;

  private $errors;

  protected function __construct()
  {
    $this->soapConfig = new SoapConfig();
    $this->client = new OboimaClient($this->soapConfig);
    $this->errors = [];
  }

  protected static $instance;
  public static function getInstance()
  {
      if (null == self::$instance)
          self::$instance = new self();

      return self::$instance;
  }

  //to-do: Не выностьи реализацию из класса!!!
  public function getErrors()
  {
      return $this->errors;
  }

  public function hasErrors()
  {
      return !empty($this->errors);
  }

  /**
   * @param Order $order
   *
   * @return string
   */
  public function exportOrderTo1C(Order $order)
  {
    $number = $this->client->exportOrder($order);
    if( preg_match('/(\d\d\d\d)$/', $number, $matches))
      return $matches[1];

    return $number;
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
   * @return \oboima\api\response\XmlResponse
   */
  public function importUserFrom1c()
  {
      $importer = new ImportUser();
      return $importer->run();
  }

    /**
     * @return \oboima\api\response\XmlResponse
     */
    public function importTokenFrom1c()
    {
        $importer = new ImportToken();
        return $importer->run();
    }

    /**
     * @return \oboima\api\response\XmlResponse
     */
    public function importInvoiceFrom1c()
    {
        $importer = new ImportInvoice();
        return $importer->run();
    }

    /**
     * @return \oboima\api\response\XmlResponse
     */
    public function importMessageFrom1C()
    {
        $api = new ImportMessage();
        $response = $api->run();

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
    // TODO: это счета для онлайн оплаты, по которым нужно прокидывать данные в банк

    return null;
  }

    /**
     * @param $orderGuid
     * @param bool $silent
     * @return null|export\dto\response\ReturnInvoicePrintFormResponse
     * @throws Exception
     */
  public function getInvoicePrintForm($orderGuid, $silent = false)
  {
      try
      {
          return $this->client->getInvoicePrintForm($orderGuid);
      }
      catch (Exception $e)
      {
          if ($silent)
              $this->errors[] = $e->getMessage();
          else
              throw $e;
      }

      return null;
  }

    /**
     * @param $messageGuid
     * @param bool $silent - бросать или нет Exception'ы
     * @return bool
     * @throws Exception
     */
  public function markMessageToCustomerAsReaded($messageGuid, $silent = false)
  {
      try
      {
          return $this->client->markMessageToCustomerAsReaded($messageGuid);
      }
      catch (Exception $e)
      {
          if ($silent)
              $this->errors[] = $e->getMessage();
          else
              throw $e;
      }

      return false;
  }
}