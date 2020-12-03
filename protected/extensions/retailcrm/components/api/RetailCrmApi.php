<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\retailCrm\components\api;

use argilla\ext\retailCrm\components\api\elements\Store;
use argilla\ext\retailCrm\components\RetailCrmHelper;
use argilla\ext\retailCrm\components\RetailCrmLogger;
use argilla\ext\retailCrm\components\api\elements\Prices;
use argilla\ext\retailCrm\handlers\Events;
use argilla\order\entity\Order;
use argilla\order\entity\Status;
use argilla\order\entity\Payment;
use argilla\order\repository\OrderRepository;

use Utils, CException, Yii, Arr, RuntimeException, Callback, Exception;
use DateTime;

Yii::import('frontend.share.helpers.Utils');
Yii::import('frontend.share.helpers.Arr');

class RetailCrmApi
{
  protected $endRequest;

  /**
   * @var RetailCrmLogger
   */
  protected $logger;

  protected $loggerDumpPrice;

  /**
   * @var RetailCrmApiConfig
   */
  protected $apiConfig;

  /**
   * @var RetailCrmDataManager
   */
  protected $dataManager;

  /**
   * @var \RetailCrm\Methods\V5\Orders|\RetailCrm\Methods\V5\Customers|\RetailCrm\Methods\V5\Stores|\RetailCrm\Methods\V5\References $client
   */
  protected $client;

  private $lastRequestTime;

  private $requestCounter;

  /**
   * @var RetailCrmHelper
   */
  private $helper;

  /**
   * RetailCrmApi constructor.
   *
   * @param bool $catchErrors
   * @param bool $showDisplayErrors - выводить ошибки в выходной поток, а не только в лог
   * @param bool $endRequest - отдвать браузеру ответ перед созданием заказав, и дальше рабоатать в фоне
   *
   * @throws CException
   */
  public function __construct($catchErrors = false, $showDisplayErrors = true, $endRequest = true)
  {
    $this->endRequest = $endRequest;

    $this->logger = new RetailCrmLogger('retail_crm.log', $catchErrors, false);
    $this->logger->showLog = $showDisplayErrors;

    $this->loggerDumpPrice = new RetailCrmLogger('retail_crm_dump_price.log', $catchErrors, false);
    $this->loggerDumpPrice->showLog = $showDisplayErrors;

    $this->config = new RetailCrmApiConfig();
    $this->dataManager = new RetailCrmDataManager();
    $this->dataManager->idPrefix = $this->config->getIdPrefix();

    $client = new \RetailCrm\ApiClient(
      $this->config->getUrl(),
      $this->config->getApiKey()
    );

    $this->client = $client->request;
    $this->helper = new RetailCrmHelper();
  }

  public function setDataManager($dataManager)
  {
    $this->dataManager = $dataManager;
  }

  /**
   * @param Order $order
   *
   * @throws CException
   */
  public function createOrder(Order $order)
  {
    if( $this->config->isDisabled() )
      return;

    if( $this->endRequest )
      Utils::finishRequest();

    try
    {
      $data = $this->dataManager->getOrderData($order);
    }
    catch(CException $e)
    {
      $this->logger->error('Ошибка в формировании данных для RetailCrm. '.$e->getMessage());
      return;
    }


    $this->setCustomerData($data);

    $arrayObject = new \ArrayObject($data);
    Yii::app()->eventManager->trigger(Events::MAKE_ORDER, $arrayObject, $order);
    $data = $arrayObject->getArrayCopy();
    if( $retailCrmOrderId = $this->sendOrder($data, $order) )
    {
      $order->setRetailCrmId($retailCrmOrderId);
      //$this->updateOrderStatus($order, Status::ORDER_STATUS_COMPLETE);
      $this->setRetailCrmUrl('{{order}}', $order->getId(), $retailCrmOrderId);
    }
  }

  public function createCallback(Callback $model)
  {
    if( $this->config->isDisabled() )
      return;

    if( $this->endRequest )
      Utils::finishRequest();

    try
    {
      $callbackData = $this->dataManager->getCallbackData($model);
    }
    catch(CException $e)
    {
      $this->logger->error('Ошибка в формировании данных для RetailCrm. '.$e->getMessage());
      return;
    }
    $this->setCustomerData($callbackData);

    if( $retailCrmOrderId = $this->sendOrder($callbackData, $model) )
    {
      $this->setRetailCrmUrl('{{order}}', $model->id, $callbackData['number']);
    }
  }

  public function updateRemainders(array $offers)
  {
    $logger = $this->loggerDumpPrice;
    $this->senderLimit();
    try
    {
      $result = $this->client->storeInventoriesUpload($offers, $this->config->getSite());
      //$this->trace($offers, $logger);
      $logger->log('Данных для записи в retailCrm '.count($offers), true);
      $resultText = print_r($result, true);

      if( strpos($resultText, "error") !== false )
      {
        $logger->error('Ответ от storeInventoriesUpload: '.$resultText, true);
      }
      else if( strpos($resultText, "notFound") !== false || strpos($resultText, "warning") !== false)
      {
        $logger->warning('Ответ от storeInventoriesUpload: '.$resultText, true);
      }
      else
      {
        $logger->log('Ответ от storeInventoriesUpload: '.$resultText, true);
      }
    }
    catch(CException $e)
    {
      $logger->error('Ошибка в данных об остатках в RetailCrm. '.$e->getMessage());
    }
  }

  /**
   * @param array $filter
   * @param int $page
   * @param int $limit
   *
   * @return null
   */
  public function getOrders($filter = [], $page = 1, $limit = 100)
  {
    try
    {
      /**
       * @var \RetailCrm\Response\ApiResponse $response
       */
      $response = $this->client->ordersList($filter, $page, $limit);
    }
    catch(\RetailCrm\Exception\CurlException $e)
    {
      if( $this->config->isLog() )
        $this->logger->error("Сетевые проблемы. Ошибка подключения к retailCRM: ".$e->getMessage());

      return null;
    }

    if( $response->isSuccessful() )
    {
      /**
       * todo: Вернуть итератор
       */
      return $response->orders;
    }
    else
    {
      if( $this->config->isLog() )
      {
        $errorMessage = "Ошибка! [Статус HTTP-ответа ".$response->getStatusCode()."] ".$response->getErrorMsg().'.';
        if( $response->offsetExists('errors') )
          $errorMessage .= ' '.$response->offsetGet('errors');

        $this->logger->error($errorMessage);
      }
    }

    return null;
  }

  public function getStatusList()
  {
    try
    {
      /**
       * @var \RetailCrm\Response\ApiResponse $response
       */
      $response = $this->client->statusesList();
    }
    catch(\RetailCrm\Exception\CurlException $e)
    {
      if( $this->config->isLog() )
        $this->logger->error("Сетевые проблемы. Ошибка подключения к retailCRM: ".$e->getMessage());

      return null;
    }

    if( $response->isSuccessful() )
    {
      return $response->statuses;
    }
    else
    {
      if( $this->config->isLog() )
      {
        $errorMessage = "Ошибка! [Статус HTTP-ответа ".$response->getStatusCode()."] ".$response->getErrorMsg().'.';
        if( $response->offsetExists('errors') )
          $errorMessage .= ' '.$response->offsetGet('errors');

        $this->logger->error($errorMessage);
      }
    }

    return null;
  }

  public function getStatusGroupList()
  {
    try
    {
      /**
       * @var \RetailCrm\Response\ApiResponse $response
       */
      $response = $this->client->statusGroupsList();
    }
    catch(\RetailCrm\Exception\CurlException $e)
    {
      if( $this->config->isLog() )
        $this->logger->error("Сетевые проблемы. Ошибка подключения к retailCRM: ".$e->getMessage());

      return null;
    }

    if( $response->isSuccessful() )
    {
      return $response->statusGroups;
    }
    else
    {
      if( $this->config->isLog() )
      {
        $errorMessage = "Ошибка! [Статус HTTP-ответа ".$response->getStatusCode()."] ".$response->getErrorMsg().'.';
        if( $response->offsetExists('errors') )
          $errorMessage .= ' '.$response->offsetGet('errors');

        $this->logger->error($errorMessage);
      }
    }

    return null;
  }

  public function checkDebugMode()
  {
    if( $this->config->isDisabledByCookie() )
    {
      Yii::app()->clientScript->registerCss("RetailCrmDebugHint", "
        .debug-alert{
          position: fixed;
          bottom: 10px;
          color: #8a6d3b;
          background-color: #fcf8e3;
          border-color: #faebcc;
          padding: 15px;
          margin-bottom: 20px;
          border: 1px solid transparent;
          border-radius: 4px;
        }
      ");

      Yii::app()->clientScript->registerScript("RetailCrmDebugHint", "
      var node = document.createElement('div');
      node.className = 'debug-alert';
      node.appendChild(document.createTextNode('Внимание, включен режим отладки! Заказы в RetailCrm пердаватся не будт.'));
      document.body.appendChild(node);
      ", \CClientScript::POS_LOAD);
    }
  }

  /**
   * Возвращает количество остатков
   * @param array $filter
   * @param int $page
   */
  public function getRemainders($filter = [], $page = 1)
  {
    $result = $this->client->storeInventories($filter, $page, null);
    $this->checkResponse($result);
    $resultText = print_r($result, true);
  }

  public function getProducts($filter = [], $page = 1)
  {
    $result = $this->client->storeProducts($filter, $page, null);
    $this->checkResponse($result);
    $resultText = print_r($result, true);
  }

  public function getDeliveryList(): array
  {
    $result = $this->client->deliveryTypesList();
    $this->checkResponse($result);
    return $result->deliveryTypes;
  }

  public function getPaymentList(): array
  {
    $result = $this->client->paymentTypesList();
    $this->checkResponse($result);
    return $result->paymentTypes;
  }

  public function getUnitList(): array
  {
    $result = $this->client->unitsList();
    $this->checkResponse($result);
    return $result->units;
  }

  /**
   * @param Prices[] $prices
   * api/v5/store/prices/upload
   */
  public function updatePrice(array $prices)
  {
    $logger = $this->loggerDumpPrice;

    $this->senderLimit();

    try
    {
      $result = $this->client->storePricesUpload($prices, $this->config->getSite());
      $logger->log('Передано '.count($prices).' цен', true);
      $resultText = print_r($result, true);

      if( strpos($resultText, "error") !== false )
      {
        $logger->error('Ответ от storePricesUpload: '.$resultText, true);
      }
      else if( strpos($resultText, "notFound") !== false || strpos($resultText, "warning") !== false)
      {
        $logger->warning('Ответ от storePricesUpload: '.$resultText, true);
      }
      else
      {
        $logger->log('Ответ от storePricesUpload: '.$resultText, true);
      }
    }
    catch(CException $e)
    {
      $logger->error('Ошибка в данных о ценах RetailCrm. '.$e->getMessage());
    }
  }

  /**
   * @return RetailCrmLogger
   */
  public function getLogger()
  {
    return $this->logger;
  }

  public function checkSite()
  {
    $result = $this->client->sitesList();

    if( !$result->isSuccessful() || !isset($result['sites']))
      throw new RuntimeException('Ошибка! Не удалось получить список магазинов.');

    foreach($result['sites'] as $shop)
    {
      if( $shop['code'] == $this->config->getSite() )
        return true;
    }

    throw new RuntimeException('Ошибка! В списке магазинов отсутствует магазин с символьным кодом '.$this->config->getSite().'. Проверьтье настроики .env RETAILCRM_SITE и настройки '.env('RETAILCRM_URL').'/admin/sites');
  }

  public function setWarehouse(Store $store)
  {
    $this->senderLimit();
    $result = $this->client->storesEdit((array) $store);

    $this->checkResponse($result);
  }

  public function getWarehouseList()
  {
    $result = $this->client->storesList();
    $this->checkResponse($result);

    return Arr::get($result, 'stores', []);
  }

  public function createPayment(Payment $payment)
  {
    $paymentData = $this->dataManager->getPaymentData($payment);

    $this->trace($paymentData);
    $result = $this->client->ordersPaymentCreate($paymentData, $this->config->getSite());
    $this->checkResponse($result);
  }

  public function updatePaymentByExternalId(Payment $payment)
  {
    throw new RuntimeException('Обращение к палтежам по externalId запрешено, это парамета больше не передается для избежания кофликтов');

    $paymentData = $this->dataManager->getPaymentData($payment);

    $this->trace($paymentData);
    $result = $this->client->ordersPaymentEdit($paymentData, 'externalId', $this->config->getSite());
    $this->checkResponse($result);
  }

  public function updatePaymentByRetailCrmOrderId($retailCrmOrderId, Payment $payment)
  {
    if( !($orders = $this->getOrders(['ids' => [$retailCrmOrderId]])) )
      throw new RuntimeException('Не найден заказ c retailCrm id = '.$retailCrmOrderId);

    $order = reset($orders);
    $retailPayment = reset($order['payments']);
    if( empty($retailPayment['id']) )
      throw new RuntimeException('Не найден платеж в заказе с retailCrm id = '.$retailCrmOrderId);

    $paymentData = $this->dataManager->getPaymentData($payment);
    $paymentData['id'] = $retailPayment['id'];

    $this->trace($paymentData);
    $result = $this->client->ordersPaymentEdit($paymentData, 'id', $this->config->getSite());
    $this->checkResponse($result);
  }

  /**
   * @param array $data
   *
   * @return null
   */
  private function setCustomerData(&$data = array())
  {
    $filter = array();

    if( !empty($data['phone']) )
      $filter['name'] = $data['phone'];
    else if( !empty($data['email']) )
      $filter['email'] = $data['email'];
    else
    {
      $nameArray = array();
      if( !empty($data['lastName']) )
        $nameArray[] = $data['lastName'];
      if( !empty($data['firstName']) )
        $nameArray[] = $data['firstName'];
      if( !empty($data['patronymic']) )
        $nameArray[] = $data['patronymic'];

      if( !empty($nameArray) )
        $filter['name'] = implode(' ', $nameArray);
    }

    if( empty($filter) )
      return;

    try
    {
      /**
       * @var \RetailCrm\Response\ApiResponse $response
       */
      $response = $this->client->customersList($filter);
    }
    catch(\RetailCrm\Exception\CurlException $e)
    {
      if( $this->config->isLog() )
        $this->logger->error("Сетевые проблемы. Ошибка подключения к retailCRM: ".$e->getMessage());

      return;
    }

    if( $response->isSuccessful() )
    {
      if( !($user = Arr::reset($response->customers)) )
        return;

      if( isset($user['id']) )
      {
        $data['customer']['id'] = $user['id'];
      }
    }
    else
    {
      if( $this->config->isLog() )
      {
        $errorMessage = "Ошибка при запросе пользователей: [Статус HTTP-ответа ".$response->getStatusCode()."] ".$response->getErrorMsg().'.';
        if( $response->offsetExists('errors') )
          $errorMessage .= ' '.$response->offsetGet('errors');

        $this->logger->error($errorMessage);
      }
    }
  }

  /**
   * Проверяет соответствие символьного кода мигазина RetailCRM и значение переменно окружения RETAILCRM_SITE
   * @return bool
   */

  /**
   * @param array $data
   * @param Order|Callback $model
   *
   *@return null|string $retailCrmId
   */
  private function sendOrder(array $data, $model)
  {
    if( $model instanceof Callback )
    {
      $id = $model->id;
    }
    else if( $model instanceof Order )
    {
      $id = $model->getId();
    }

    $className = get_class($model);

    try
    {
      $this->trace($data);
      $response = $this->client->ordersCreate($data, $this->config->getSite());
    }
    catch(\RetailCrm\Exception\CurlException $e)
    {
      if( $this->config->isLog() )
        $this->logger->error("Сетевые проблемы. Ошибка подключения к retailCRM: ".$e->getMessage());

      return null;
    }

    if( $response->isSuccessful() && 201 === $response->getStatusCode() )
    {
      if( $this->config->isLog() )
        $this->logger->log("Заказ успешно создан model = {$className} id = {$id} retail_crm_id = {$response->id}");

      return $response->id;
    }
    else
    {
      if( $this->config->isLog() )
      {
        $errorMessage = "Ошибка создания заказа model = {$className} id = {$id}: [Статус HTTP-ответа ".$response->getStatusCode()."] ".$response->getErrorMsg().'.';
        if( $response->offsetExists('errors') )
          $errorMessage .= ' '.print_r($response->offsetGet('errors'), true);

        $this->logger->error($errorMessage);
      }
    }

    return null;
  }

  /**
   * @param Order $order
   * @param integer $statusId
   *
   * @throws RuntimeException
   */
  private function updateOrderStatus($order, $statusId)
  {
    try
    {
      $order->getStatus()->setId($statusId);
      $repository = new OrderRepository();
      $repository->updateOrder($order);
    }
    catch(Exception $e)
    {
      throw new RuntimeException('Ошибка изменения статуса заказа '.$order->getId());
    }
  }

  /**
   * @param string $table
   * @param $primaryKey
   * @param $orderId
   */
  public function setRetailCrmUrl($table, $primaryKey, $orderId)
  {
    $retailCrmUrl = $this->config->getUrl().'/orders/'.mb_strtolower($orderId).'/edit';

    if( $column = Yii::app()->db->schema->getTable($table)->getColumn('retail_crm_url') )
    {
      $criteria = new \CDbCriteria();
      $criteria->compare('id', $primaryKey);
      $command = Yii::app()->db->commandBuilder->createUpdateCommand($table, ['retail_crm_url' => $retailCrmUrl], $criteria);
      $command->execute();
    }
  }

  /**
   * При обращении к API разрешается обращаться не чаще 10 запросов в секунду с одного IP.
   *
   * @param int $operationOnSecond
   */
  private function senderLimit($operationOnSecond = 10)
  {
    $currentTime = microtime(true);

    if( ($this->requestCounter + 1) == $operationOnSecond)
    {
      $delta = $currentTime - $this->lastRequestTime;

      if( $delta > 1 )
      {
        $this->requestCounter = 0;
        $this->lastRequestTime = $currentTime;
      }
      else
      {
        $sleep = (1 - $delta) * 1000000;
        usleep($sleep);
      }
    }

    $this->requestCounter++;

    if( is_null($this->lastRequestTime) )
      $this->lastRequestTime = $currentTime;
  }

  /**
   * @param  \RetailCrm\Response\ApiResponse $response
   */
  private function checkResponse($response)
  {
    if( $response->isSuccessful() )
      return;

    $responseText = print_r($response, true);
    $calls = debug_backtrace(0, 2);
    $message = 'Ошибка в методе '.$calls[1]['function'].' классы '.__CLASS__;
    $message .= PHP_EOL.$responseText;

    $this->logger->error($message);

    throw new RuntimeException($message);
  }

  private function trace($data, RetailCrmLogger $logger = null)
  {

    if( !$this->config->isTrace() )
      return;

    $logger = is_null($logger) ? $this->logger : $logger;
    $logger->log(print_r($data, true));
  }

}