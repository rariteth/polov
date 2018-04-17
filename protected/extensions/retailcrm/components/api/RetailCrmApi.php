<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\retailCrm\components\api;

use argilla\ext\retailCrm\components\RetailCrmLogger;
use argilla\ext\retailCrm\components\api\elements\Prices;
use argilla\order\domains\Order;
use argilla\order\domains\Status;
use argilla\order\repository\OrderRepository;

use Utils, CException, Yii, Arr, RuntimeException, Callback, Exception;

Yii::import('frontend.share.helpers.Utils');
Yii::import('frontend.share.helpers.Arr');

class RetailCrmApi
{
  /**
   * @var RetailCrmLogger
   */
  protected $logger;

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

  public function __construct($catchErrors = false)
  {
    $this->logger = new RetailCrmLogger('retail_crm.log', $catchErrors, false);
    $this->config = new RetailCrmApiConfig();
    $this->dataManager = new RetailCrmDataManager();

    $client = new \RetailCrm\ApiClient(
      $this->config->getUrl(),
      $this->config->getApiKey()
    );

    $this->client = $client->request;
  }

  public function setDataManager($dataManager)
  {
    $this->dataManager = $dataManager;
  }

  public function createOrder(Order $order)
  {
    if( $this->config->isDisabled() )
      return;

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
    if( $retailCrmOrderId = $this->sendOrder($data, $order) )
    {
      //$this->updateOrderStatus($order, Status::ORDER_STATUS_COMPLETE);
      $this->setRetailCrmUrl('{{order}}', $order->getId(), $retailCrmOrderId);
    }
  }

  public function createCallback(Callback $model)
  {
    if( $this->config->isDisabled() )
      return;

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
    try
    {
      $result = $this->client->storeInventoriesUpload($offers, $this->config->getSite());
      $this->logger->log('Данных для записи в retailCrm '.count($offers), true);
      $resultText = print_r($result, true);

      if( strpos($resultText, "error") !== false )
      {
        $this->logger->error('Ответ от storeInventoriesUpload: '.$resultText, true);
      }
      else if( strpos($resultText, "notFound") !== false || strpos($resultText, "warning") !== false)
      {
        $this->logger->warning('Ответ от storeInventoriesUpload: '.$resultText, true);
      }
      else
      {
        $this->logger->log('Ответ от storeInventoriesUpload: '.$resultText, true);
      }
    }
    catch(CException $e)
    {
      $this->logger->error('Ошибка в данных об остатках в RetailCrm. '.$e->getMessage());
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
   * @param Prices[] $prices
   */
  public function updatePrice(array $prices)
  {
    try
    {
      $result = $this->client->storePricesUpload($prices, $this->config->getSite());
      $this->logger->log('Передано '.count($prices).' цен', true);
      $resultText = print_r($result, true);

      if( strpos($resultText, "error") !== false )
      {
        $this->logger->error('Ответ от storePricesUpload: '.$resultText, true);
      }
      else if( strpos($resultText, "notFound") !== false || strpos($resultText, "warning") !== false)
      {
        $this->logger->warning('Ответ от storePricesUpload: '.$resultText, true);
      }
      else
      {
        $this->logger->log('Ответ от storePricesUpload: '.$resultText, true);
      }
    }
    catch(CException $e)
    {
      $this->logger->error('Ошибка в данных о ценах RetailCrm. '.$e->getMessage());
    }

    ///api/v5/store/prices/upload
  }

  /**
   * @return RetailCrmLogger
   */
  public function getLogger()
  {
    return $this->logger;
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
      $response = $this->client->ordersCreate($data);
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
}