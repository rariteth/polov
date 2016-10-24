<?php

use Wikimart\MerchantAPIClient\Client as WikimartClient;
use argilla\ext\activizm\Client as ActivizmClient;

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class SyncOrdersController extends FController
{
  /** @var \argilla\ext\activizm\Client */
  private $activizmClient;

  /** @var \Wikimart\MerchantAPIClient\Client */
  private $wikimartClient;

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
    /*

    $mapper = new \argilla\ext\order\mapper\OrderDataMapper();
    $this->dbRepository = new \argilla\ext\order\repository\OrderCommandRepository($mapper);
    $this->logger = new ConsoleFileLogger('sync-orders.log');
    */
    return parent::init();
  }

  public function actionWikimart()
  {

  }

  public function actionActivizm()
  {
    $result = $this->activizmClient->ping();
    CVarDumper::dump($result, 10, true);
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

    return require($configPath);
  }
}