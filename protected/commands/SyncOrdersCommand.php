<?php

use Wikimart\MerchantAPIClient\Client as WikimartClient;
use argilla\ext\activizm\Client as ActivizmClient;

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class SyncOrdersCommand extends CConsoleCommand
{
  /** @var \argilla\ext\activizm\Client */
  private $activizmClient;

  /** @var \Wikimart\MerchantAPIClient\Client */
  private $wikimartClient;

  /** @var \argilla\order\repository\OrderCommandRepository */
  private $dbRepository;

  /** @var  \ConsoleFileLogger */
  private $logger;

  public function init()
  {
    $amConf = GlobalConfig::instance()->getServiceConfig('activizm');
    $this->activizmClient = new ActivizmClient($amConf['login'], $amConf['password'], $amConf['apiUrl']);

    $wmConf = GlobalConfig::instance()->getServiceConfig('wikimart');
    $this->wikimartClient = new WikimartClient($wmConf['apiUrl'], $wmConf['login'], $wmConf['password'], WikimartClient::DATA_JSON);

    $mapper = new \argilla\order\mapper\OrderDataMapper();
    $this->dbRepository = new \argilla\order\repository\OrderCommandRepository($mapper);
    $this->logger = new ConsoleFileLogger('sync-orders.log');

    return parent::init();
  }

  /**
   * Получение новых заказов из активизма
   */
  public function actionActivizm()
  {
    $applyOrders = $this->activizmClient->getOrders(ActivizmClient::STATUS_APPLY);
    foreach( $applyOrders as $orderNumber )
    {
      //Проверяем наличие заказа в магазине
      $isOrderExist = $this->dbRepository->getOrderByCondition('type = "activizm" AND external_id = :id', [':id' => $orderNumber]);
      if( $isOrderExist )
        continue;

      //Если заказа ещё нет, обрабатываем и сохраняем
      $response = $this->activizmClient->getOrderDetails($orderNumber);
      $order = \argilla\order\factory\ActivizmFactory::createOrder($response);

      $transaction = Yii::app()->db->beginTransaction();
      $saveOrder = $this->dbRepository->createOrder($order);
      if( !$saveOrder->getId() )
      {
        $transaction->rollback();
        $this->logger->error("Activizm. Заказ #{$orderNumber} не сохранен.");
      }
      else
      {
        $transaction->commit();
        $this->logger->log("Activizm. Заказ #{$orderNumber} сохранен. (id {$saveOrder->getId()})");
        $this->activizmClient->setOrderStatus($orderNumber, ActivizmClient::STATUS_PROCESSED, null, '');
      }
    }
  }

  /**
   * Получение новых заказов из викимарт
   * @throws CException
   */
  public function actionWikimart()
  {
    //Из викимарт забираем новые заказы за последние 3 дня
    $dateFrom = new DateTime();
    $dateFrom->modify('-3 day');
    $response = $this->wikimartClient->methodGetOrderList(100, 1, WikimartClient::STATUS_OPENED, $dateFrom);
    if( $response->getHttpCode() !== 200 )
    {
      $errorMessage = 'Не удалось получить данные от Wikimart - '.$response->getError();
      $this->logger->error($errorMessage);
      throw new CException($errorMessage);
    }
    $data = $response->getData();
    $applyOrders = $data->orders;

    foreach( $applyOrders as $applyOrder )
    {
      //Проверяем наличие заказа в магазине
      $isOrderExist = $this->dbRepository->getOrderByCondition('type = "wikimart" AND external_id = :id', [':id' => $applyOrder->id]);
      if( $isOrderExist )
        continue;

      //Необходимо принять заказ, чтобы получить данные о покупателе
      $this->logger->log("Wikimart. Принят заказ #{$applyOrder->id}");
      $this->wikimartClient->methodSetOrderStatus(intval($applyOrder->id), WikimartClient::STATUS_CONFIRMED, null, 'done');
      $applyOrder = $this->wikimartClient->methodGetOrder($applyOrder->id)->getData();

      $order = \argilla\order\factory\WikimartFactory::createOrder($applyOrder);
      $transaction = Yii::app()->getDb()->beginTransaction();
      $saveOrder = $this->dbRepository->createOrder($order);

      if( !$saveOrder->getId() )
      {
        $transaction->rollback();
        $this->logger->log("Wikimart. Заказ #{$applyOrder->id} не сохранен.");
      }
      else
      {
        $transaction->commit();
        $this->logger->log("Wikimart. Заказ #{$applyOrder->id} сохранен. (id {$saveOrder->getId()})");
      }
    }
  }

  /**
   * Получение конфигурации сервисов
   * @return array
   * @throws CException
   */
  private function getConfig()
  {
    $configPath = Yii::getPathOfAlias('frontend.config').'/services.php';
    if( !file_exists($configPath) )
      throw new CException('Файл конфигурации сервисов не найден');

    $config = require($configPath);
    return $config;
  }
}