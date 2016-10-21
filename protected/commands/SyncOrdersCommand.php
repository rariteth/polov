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

  /** @var \argilla\ext\order\repository\OrderCommandRepository */
  private $dbRepository;

  /** @var  \ConsoleFileLogger */
  private $logger;

  public function init()
  {
    $config = $this->getConfig();

    $this->activizmClient = new ActivizmClient(
      $config['activizm']['login'],
      $config['activizm']['password'],
      $config['activizm']['apiUrl']
    );

    $this->wikimartClient = new WikimartClient(
      $config['wikimart']['apiUrl'],
      $config['wikimart']['login'],
      $config['wikimart']['password'],
      WikimartClient::DATA_JSON
    );

    $mapper = new \argilla\ext\order\mapper\OrderDataMapper();
    $this->dbRepository = new \argilla\ext\order\repository\OrderCommandRepository($mapper);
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
      $order = \argilla\ext\order\factory\ActivizmFactory::createOrder($response);
      $saveOrder = $this->dbRepository->createOrder($order);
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
      throw new CException('Не удалось получить данные от Wikimart - '.$response->getError());
    $data = $response->getData();
    $applyOrders = $data->orders;

    foreach( $applyOrders as $applyOrder )
    {
      //Проверяем наличие заказа в магазине
      $isOrderExist = $this->dbRepository->getOrderByCondition('type = "wikimart" AND external_id = :id', [':id' => $applyOrder->id]);
      if( $isOrderExist )
        continue;

      $order = \argilla\ext\order\factory\WikimartFactory::createOrder($applyOrder);
      $transaction = Yii::app()->getDb()->beginTransaction();
      $saveOrder = $this->dbRepository->createOrder($order);
      if($saveOrder)
        $transaction->commit();
      else
        $transaction->rollback();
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

    return require_once($configPath);
  }
}