<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\ext\activizm;

class Client
{
  /** @var integer оформлен */
  const STATUS_APPLY = 3;

  /** var integer  на исполнении */
  const STATUS_PROCESSED = 4;

  /** var integer отказ от выполнения */
  const STATUS_CANCEL = 5;

  /** var integer выполнен */
  const STATUS_SUCCESSFUL = 6;

  /** var integer отказ при доставке */
  const STATUS_CANCEL_ON_DELIVERY = 8;

  /** @var integer Курьерская доставка */
  const DELIVERY_COURIER = 1;

  /** @var integer Самовывоз */
  const DELIVERY_SELF = 2;

  /** @var integer Доставка в регионы РФ  */
  const DELIVERY_REGION = 3;

  private $client;

  /**
   * @param string $login
   * @param string $password
   */
  public function __construct($login, $password, $apiUrl)
  {
    $this->client = new \JsonRPC\Client($apiUrl);
    $this->client->authentication($login, $password);
    //TODO: на продакшене в консоли не проходит ssl верификация
    $this->client->getHttpClient()->withoutSslVerification();
  }


  /**
   * Метод используется для проверки доступности API и авторизационных данных партнера
   * @return mixed
   */
  public function ping()
  {
    return $this->client->execute('ping');
  }

  /**
   * Метод возвращает список статусов системы, в которых может находиться заказ.
   * @return mixed
   */
  public function getOrderStatuses()
  {
    return $this->client->execute('getOrderStatuses');
  }

  /**
   * Метод возвращает список статусов системы с указанием статуса,
   * к которому относится причина.
   * @return mixed
   */
  public function getOrderStatusCauses()
  {
    return $this->client->execute('getOrderStatusCauses');
  }

  /**
   * Метод возвращает количество заказов партнера, которые имеют указанный статус
   * @param null $statusId
   * @return mixed
   */
  public function getOrdersCount($statusId = null)
  {
    return $this->client->execute('getOrdersCount', ['statusId' => $statusId]);
  }

  /**
   * Метод возвращает список номеров заказов (Id), которые имеют указанный статус.
   * @param null $statusId
   * @param int $page
   */
  public function getOrders($statusId = null, $page = 1)
  {
    return $this->client->execute('getOrders', ['statusId' => $statusId, 'page' => $page]);
  }

  /**
   * Метод возвращает детальную информацию по заказу и его составу.
   * @param $orderNumber
   */
  public function getOrderDetails($orderNumber)
  {
    return $this->client->execute('getOrderDetails', ['orderNumber' => $orderNumber]);
  }

  /**
   * Метод возвращает список видов доставки системы.
   * @return mixed
   */
  public function getDeliveryTypes()
  {
    return $this->client->execute('getDeliveryTypes');
  }

  /**
   * Метод возвращает список видов оплаты системы.
   * @return mixed
   */
  public function getPaymentTypes()
  {
    return $this->client->execute('getPaymentTypes');
  }

  /**
   * Метод предназначен для смены статуса заказа.
   * @param $orderNumber
   * @param $statusId
   * @param $causeId
   * @param $comment
   */
  public function setOrderStatus($orderNumber, $statusId, $causeId = null, $comment = null)
  {
    $params = ['orderNumber' => $orderNumber, 'statusId' => $statusId];
    if($causeId !== null) {
      $params['causeId'] = $causeId;
    }
    return $this->client->execute('setOrderStatus', $params);
  }
}