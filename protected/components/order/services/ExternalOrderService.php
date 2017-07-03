<?php

namespace argilla\order\services;

use \Yii;

use Wikimart\MerchantAPIClient\Client as WikimartClient;
use argilla\ext\activizm\Client as ActivizmClient;
use argilla\order\interfaces\IOrder;

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 * Сервис по работе с внешними заказами
 */
class ExternalOrderService
{
  /** @var \argilla\ext\activizm\Client */
  private $activizmClient;

  /** @var \Wikimart\MerchantAPIClient\Client */
  private $wikimartClient;

  /** @var \argilla\order\repository\OrderCommandRepository */
  private $dbRepository;

  /** @var  \ConsoleFileLogger */
  private $logger;

  public function __construct()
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

    $mapper = new \argilla\order\mapper\OrderDataMapper();
    $this->dbRepository = new \argilla\order\repository\OrderCommandRepository($mapper);
  }

  public function onOrderAfterUpdate(\CEvent $event)
  {
    if( !isset($event->params['order']) )
      return false;
    /** @var IOrder $order */
    $order = $event->params['order'];
    if( $order->getType() === 'activizm' )
      return $this->updateActivizmOrder($order);
    elseif( $order->getType() === 'wikimart' )
      return $this->updateWikimartOrder($order);

    return false;
  }

  public function updateActivizmOrder(IOrder $order)
  {
    if( (int)$order->getStatus()->getId() === 10 )
    {
      $comment = empty($order->getManagerComment()) ? 'Заказ принят покупателем' : $order->getManagerComment();

      return $this->activizmClient->setOrderStatus($order->getExternalId(), ActivizmClient::STATUS_SUCCESSFUL, null, $comment);
    }

    if( (int)$order->getStatus()->getId() === 6 )
    {
      $comment = empty($order->getManagerComment()) ? 'Заказ отменен покупателем' : $order->getManagerComment();

      return $this->activizmClient->setOrderStatus($order->getExternalId(), ActivizmClient::STATUS_CANCEL, null, $comment);
    }
  }

  public function updateWikimartOrder(IOrder $order)
  {
    if( (int)$order->getStatus()->getId() === 10 )
    {
      $comment = empty($order->getManagerComment()) ? 'Заказ принят покупателем' : $order->getManagerComment();

      //$this->wikimartClient->methodSetOrderStatus(intval($order->getExternalId()), WikimartClient::STATUS_CONFIRMED)
      return false;
    }

    if( (int)$order->getStatus()->getId() === 6 )
    {
      $comment = empty($order->getManagerComment()) ? 'Заказ отменен покупателем' : $order->getManagerComment();

      return $this->wikimartClient->methodSetOrderStatus(intval($order->getExternalId()), WikimartClient::STATUS_REJECTED, null, $comment);
    }

    return false;
  }

  public function updateYandexOrder(IOrder $order)
  {
  }

  /**
   * @param IOrder $order
   *
   * @return bool
   * @throws \CDbException
   */
  public function saveExternalOrder(IOrder $order)
  {
    $transaction = \Yii::app()->getDb()->beginTransaction();
    $saveOrder = $this->dbRepository->createOrder($order);
    if( !$saveOrder->getId() )
    {
      $transaction->rollback();
      $this->logger->error("Заказ {$order->getType()}#{$order->getExternalId()} не сохранен.");

      return false;
    }

    $transaction->commit();
    $this->logger->log("Заказ {$order->getType()}#{$order->getExternalId()} успешно сохранен. (id {$saveOrder->getId()}");

    return true;
  }

  /**
   * @param $condition
   * @param array $params
   *
   * @return bool
   */
  public function isOrderExist($condition, $params = [])
  {
    $order = $this->dbRepository->getOrderByCondition($condition, $params);

    return !empty($order);
  }

  /**
   * Получение конфигурации сервисов
   * @return array
   * @throws \CException
   */
  private function getConfig()
  {
    $configPath = \Yii::getPathOfAlias('frontend.config').'/services.php';
    if( !file_exists($configPath) )
      throw new \CException('Файл конфигурации сервисов не найден');

    $config = require($configPath);

    return $config;
  }
}