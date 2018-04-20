<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\dadata;

use argilla\ext\location\interfaces\ResolverLocationInterface;
use argilla\ext\location\LocationObject;

class LocationResolver implements ResolverLocationInterface
{
  private $client;

  public function __construct()
  {
    $this->client = new DaDataApi(new DaDataConfig());
  }

  public function resolveByIp($ip)
  {
    if( $data = $this->client->getByIp($ip) )
    {
      return $this->createLocationObjectByData($data);
    }

    return null;
  }

  public function resolveByCity($city)
  {
    if( $data = $this->client->getByAddress($city) )
    {
      return $this->createLocationObjectByData($data);
    }

    return null;
  }

  public function getSuggestionsByAddress($address, $limit)
  {
    if( $data = $this->client->getSuggestionsByAddress($address, $limit) )
    {
      return $this->createLocationObjectList($data);
    }

    return null;
  }

  public function getById($id)
  {
    if( $data = $this->client->getById($id) )
    {
      return $this->createLocationObjectByData($data);
    }

    return null;
  }

  private function createLocationObjectByData($data)
  {
    $locationObject = new LocationObject();
    $locationObject->setCity($data['city']);
    $locationObject->setRegion($data['region_with_type']);
    $locationObject->setId($data['city_fias_id']);

    return $locationObject;
  }

  private function createLocationObjectList(array $data)
  {
    $list = [];

    foreach($data as $item)
    {
      $list[] = $this->createLocationObjectByData($item);
    }

    return $list;
  }

}