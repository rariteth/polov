<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\providers;


use argilla\ext\delivery\contracts\IDeliveryRequest;
use argilla\ext\delivery\contracts\IDeliveryResponse;
use argilla\ext\delivery\domain\DeliveryResponse;
use argilla\ext\delivery\domain\DeliveryService;
use argilla\ext\delivery\domain\Tariff;

class DpdProvider
{
  private $login = '1001027795';

  private $key = '182A17BD6FC5557D1FCA30FA1D56593EB21AEF88';

  /**
   * @param IDeliveryRequest $request
   *
   * @return IDeliveryResponse
   * @throws CityException
   */
  public function calc(IDeliveryRequest $request)
  {
    $service = DeliveryService::create('DPD', null, '/i/delivery-company-3.png');

    $deliveryResponse = new DeliveryResponse();

    $deliveryId = $request->getDeliveryTo()->getId();
    if(empty($request->getDeliveryTo()->getId()))
    {
      $deliveryId = $this->getDeliveryCityId($request->getDeliveryTo()->getName());
      if($deliveryId === null)
        $deliveryResponse->addError('Нет доставки для выбранного города.');
    }

    $query = [
      'request' =>[
        'auth' => [
          'clientNumber' => $this->login,
          'clientKey' => $this->key,
        ],
        'pickup' => [
          'cityName' => $request->getDeliveryFrom()->getName(),
        ],
        'delivery' => [
          'cityId' => $deliveryId, //Идентификатор города доставки
          'cityName' => $request->getDeliveryTo()->getName(),
        ],
        'selfPickup' => true,
        'selfDelivery' => true, //Доставка до терминала. Самовывоз с терминала.
        'weight' => $request->getWeight(),
        'volume' => $request->getVolume(),
      ]
    ];

    $client = new \SoapClient($this->getApiHost());
    $deliveryResponse->setRaw($client->getServiceCost2($query));

    if(empty($deliveryResponse->getRaw()->return))
    {
      $deliveryResponse->addError('От сервиса доставки не полученны данные');
    }
    else
    {
      $tariffs = json_decode(json_encode($deliveryResponse->getRaw()->return));
      foreach($tariffs as $t)
      {
        $tarif = new Tariff();
        $tarif->setName($t['serviceName']);
        $tarif->setMinCost($t['cost'])->setMaxCost($t['cost']);

        $date = (new \DateTime())->modify("+{$t['days']} day");
        $tarif->setMinDate($date)->setMaxDate($date);

        $deliveryResponse->addTariff($tarif);
        $service->addTariff($tarif);
      }
    }

    return $service;
  }

  public function getDeliveryCityId($name)
  {
    $query = [
      'request' => [
        'auth' => [
          'clientNumber' => $this->login,
          'clientKey' => $this->key,
        ],
      ],
    ];
    $client = new \SoapClient('http://wstest.dpd.ru/services/geography2?wsdl');
    $response = $client->getCitiesCashPay($query);
    if(empty($response->return))
      return [];

    $response = json_decode(json_encode($response->return), true);
    $response = array_filter($response, function($value) use ($name) {
      return $value['cityName'] == $name;
    });
    return empty($response) ? null : reset($response)['cityId'];
  }

  public function getApiHost()
  {
    return 'http://wstest.dpd.ru/services/calculator2?wsdl';
  }
}