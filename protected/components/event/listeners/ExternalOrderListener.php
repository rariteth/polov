<?php

use argilla\order\domains\Order;
use argilla\order\domains\Status;

use Wikimart\MerchantAPIClient\Client as WikimartClient;
use argilla\ext\activizm\Client as ActivizmClient;
use Yandex\Market\Partner\PartnerClient as MarketClient;

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

class ExternalOrderListener extends \League\Event\AbstractListener
{
  public function handle(\League\Event\EventInterface $event, $param = null)
  {
    /** @var Order $order */
    $order = $param->params['order'];
    if(!$order->isExternalOrder())
    {
      return false;
    }

    if($order->getType() == Order::TYPE_YANDEX)
      return $this->yandexOrder($order);

    if($order->getType() == Order::TYPE_WIKIMART)
      return $this->wikimartOrder($order);

    if($order->getType() == Order::TYPE_ACTIVIZM)
      return $this->activizmOrder($order);
  }

  public function yandexOrder(Order $order)
  {
    $config = GlobalConfig::instance()->getServiceConfig('yandex');
    $client = new MarketClient('943da5427f7a4077ac9eea8368d975a2');
    $client->setClientId('1ab1fff4bb3542cd9b78be420be0ed5b');
    $client->setLogin('magsportiv');
    $client->setServiceScheme(\Yandex\Market\Partner\PartnerClient::HTTP_SCHEME);

    if(!in_array($order->getStatus()->getId(), [Status::ORDER_STATUS_COMPLETE, Status::ORDER_STATUS_CANCEL, Status::ORDER_STATUS_DELIVERY]))
    {
      $client->setOrderStatus($order->getExternalId(), MarketClient::ORDER_STATUS_PROCESSING);
    }

    if($order->isDelivery())
    {
      $client->setOrderStatus($order->getExternalId(), MarketClient::ORDER_STATUS_DELIVERY);
    }

    if($order->isCanceled())
    {
      $client->setOrderStatus($order->getExternalId(), MarketClient::ORDER_STATUS_CANCELLED, MarketClient::ORDER_SUBSTATUS_USER_CHANGED_MIND);
    }

    if($order->isCompleted())
    {
      $client->setOrderStatus($order->getExternalId(), MarketClient::ORDER_STATUS_DELIVERED);
    }
  }

  public function wikimartOrder(Order $order)
  {
    $config = GlobalConfig::instance()->getServiceConfig('activizm');
    $client = new WikimartClient($config['apiUrl'], $config['login'], $config['password'], WikimartClient::DATA_JSON );

    if($order->isCanceled())
      $client->methodSetOrderStatus(intval($order->getExternalId()), WikimartClient::STATUS_REJECTED, null, '');
  }

  public function activizmOrder(Order $order)
  {
    $config = GlobalConfig::instance()->getServiceConfig('activizm');
    $client = new ActivizmClient($config['login'], $config['password'], $config['apiUrl']);

    $client->setOrderStatus($order->getExternalId(), $client::STATUS_PROCESSED);

    //Заказ выполнен
    if($order->isCompleted())
      $client->setOrderStatus($order->getExternalId(), $client::STATUS_SUCCESSFUL);

    //Заказ отменен
    if($order->isCanceled())
      $client->setOrderStatus($order->getExternalId(), $client::STATUS_CANCEL, 12);
  }
}