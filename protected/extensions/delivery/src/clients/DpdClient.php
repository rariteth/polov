<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\clients;

use argilla\ext\delivery\contracts\IDeliveryClient;

class DpdClient implements IDeliveryClient
{
  private $login = '1001027795';

  private $key = '182A17BD6FC5557D1FCA30FA1D56593EB21AEF88';

  private $test = true;

  /**
   * DpdClient constructor.
   *
   * @param string $login
   * @param string $key
   * @param bool $test
   */
  public function __construct($login, $key, $test = false)
  {
    $this->login = $login;
    $this->key   = $key;
    $this->test  = $test;
  }

  public function getUrlCost()
  {
    return $this->test ? 'http://wstest.dpd.ru/services/calculator2?wsdl' : 'http://ws.dpd.ru/services/calculator2?wsdl';
  }

  public function getUrlCities()
  {
    return $this->test ? 'http://wstest.dpd.ru/services/geography2?wsdl' : 'http://ws.dpd.ru/services/geography2?wsdl';
  }

  public function getAuthParams()
  {
    return [
      'clientNumber' => $this->login,
      'clientKey' => $this->key,
    ];
  }

  /**
   * Получение списка городов
   * @return mixed|null
   */
  public function getCities()
  {
    $query = [
      'request' => [
        'auth' => $this->getAuthParams(),
      ],
    ];
    $client = new \SoapClient($this->getUrlCities());
    $response = $client->getCitiesCashPay($query);
    return empty($response->return) ? null : json_decode(json_encode($response->return), true);
  }

  /**
   * Расчет параметров запроса
   * @param array $query
   * @return mixed|null
   */
  public function getCost($query = [])
  {
    $query = [
      'request' => array_merge(['auth' => $this->getAuthParams()], $query),
    ];
    $client = new \SoapClient($this->getUrlCost());
    $response = $client->getServiceCost2($query);
    return empty($response->return) ? null : json_decode(json_encode($response->return), true);
  }
}