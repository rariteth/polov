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

  public function actionPing()
  {
    $config = $this->getConfig();
    //НАСТРОЙКИ ПОДКЛЮЧЕНИЯ
    $url = 'https://activizm.ru/api/v1';
    $login = $config['activizm']['login'];
    $pass = $config['activizm']['password'];
    //МЕТОД API
    $request['method'] = 'ping';
    //ЗАПРОС
    $headers = array();
    $headers[] = 'Content-Type: application/json';
    $headers[] = sprintf("Authorization: Basic %s",
      base64_encode(sprintf("%s:%s", $login, $pass)));
    $request['jsonrpc'] = '2.0';
    $request['id'] = 1;
    $json = json_encode($request);
    $opts = array(
      'http' => array(
        'method'  => 'POST',
        'header'  => implode("\r\n", $headers),
        'content' => $json,
      ),
      /* СТОИТ ВКЛЮЧИТЬ SSL верификацию и все падает
      'ssl' => array(
        'verify_peer' => true,
        'verify_peer_name' => true,
      )
      //*/
    );
    $context = stream_context_create($opts);
    $response = file_get_contents($url, false, $context);

    // ОБРАБОТКА ОТВЕТА
    if ($response === false) {
      echo 'Unable to connect to ' . $url;
    }
    $decodedResponse = json_decode($response, true);
    if( isset($decodedResponse['result']['status']) && $decodedResponse['result']['status'] == 'OK' )
      echo 'Ping successful!!!';
    else
      echo 'Ping failed ;(';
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
      throw new CException('Не удалось получить данные от Wikimart - '.$response->getError());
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
      $this->wikimartClient->methodSetOrderStatus($applyOrder->id, WikimartClient::STATUS_CONFIRMED, null, 'done');
      $applyOrder = $this->wikimartClient->methodGetOrder($applyOrder->id)->getData();

      $order = \argilla\ext\order\factory\WikimartFactory::createOrder($applyOrder);
      $transaction = Yii::app()->getDb()->beginTransaction();
      $saveOrder = $this->dbRepository->createOrder($order);

      if( !$saveOrder->getId() )
      {
        $transaction->rollback();
        $this->logger->error("Wikimart. Заказ #{$applyOrder->id} не сохранен.");
      }
      else
      {
        $transaction->commit();
        $this->logger->error("Wikimart. Заказ #{$applyOrder->id} сохранен. (id {$saveOrder->getId()}");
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