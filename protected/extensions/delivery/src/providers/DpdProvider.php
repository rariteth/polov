<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\providers;

use argilla\ext\delivery\contracts\IDeliveryClient;
use argilla\ext\delivery\contracts\IDeliveryProvider;
use argilla\ext\delivery\contracts\IDeliveryRequest;
use argilla\ext\delivery\contracts\IDeliveryResponse;
use argilla\ext\delivery\domain\Tariff;

class DpdProvider implements IDeliveryProvider
{
  /** @var  \argilla\ext\delivery\clients\DpdClient */
  private $client;

  /** @var array  */
  private $cities;

  /**
   * Provider constructor.
   *
   * @param $client
   */
  public function __construct(IDeliveryClient $client)
  {
    $this->client = $client;
  }

  public function calc(IDeliveryRequest $request, IDeliveryResponse $response)
  {
    $deliveryCityId = $request->getDeliveryTo()->getId();
    $deliveryCityId =  $deliveryCityId == false ? $this->getCityId($request->getDeliveryTo()->getName()) : $deliveryCityId;

    $query = [
      'pickup' => [
        'cityName' => $request->getDeliveryFrom()->getName(),
      ],
      'delivery' => [
        'cityId' => $deliveryCityId,
        'cityName' => $request->getDeliveryTo()->getName(),
      ],
      'selfPickup' => true,
      'selfDelivery' => true, //Доставка до терминала. Самовывоз с терминала.
      'weight' => $request->getWeight(),
      'volume' => $request->getVolume(),
    ];

    $data = $this->client->getCost($query);
    $response->setRaw($data);

    if(empty($data)) {
      $response->addError('service', 'От сервиса доставки не полученны данные');
      return $response;
    }

    $tariffs = [];
    foreach($data as $item)
    {
      $date = (new \DateTime())->modify("+{$item['days']} day");

      $tariffs[] = (new Tariff())
        ->setName($item['serviceName'])
        ->setMinCost($item['cost'])
        ->setMaxCost($item['cost'])
        ->setMinDate($date)
        ->setMaxDate($date);
    }
    $response->set('dpd.tariffs', $tariffs);
    return $response;
  }

  public function getCityId($name)
  {
    $cities = $this->getCities();
    $city = array_filter($cities, function($value) use ($name) {
      return $value['cityName'] == $name;
    });
    return empty($city) ? null : reset($city)['cityId'];
  }

  protected function getCities()
  {
    if($this->cities === null)
    {
      $cities = \Yii::app()->cache->get('delivery.dpd.cities');
      if($cities === false)
      {
        $cities = $this->client->getCities();
        \Yii::app()->cache->set('delivery.dpd.cities', $cities, 86400);
      }
      $this->cities = $cities;
    }
    return $this->cities;
  }
}
