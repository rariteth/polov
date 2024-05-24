<?php

namespace argilla\ext\location;

use argilla\ext\location\interfaces\ResolverLocationInterface;

class DummyLocationResolver implements ResolverLocationInterface
{
  private $location;

  public function __construct()
  {
    $this->location = new LocationObject();
    $this->location->setId(1);
    $this->location->setCity('Москва');
    $this->location->setRegion('Москва');
  }


  public function resolveByIp($ip)
  {
    //$geo = json_decode(file_get_contents('https://polov-test.ru/sxgeo/getgeo.php?realip='.$ip), true);
    $data = array(
      'query' => $ip
    );
    $options = array(
      'http' => array(
          'method'  => 'GET',
          'header'  => array(
              'Content-type: application/json',
              'Accept: application/json',
              'Authorization: Token ' . 'f3e48dcfde2f95d0c7a3c3608c5c49023ce46858',
          ),
          'content' => json_encode($data),
      ),
    );
    $context = stream_context_create($options);
    $result = file_get_contents('https://suggestions.dadata.ru/suggestions/api/4_1/rs/iplocate/address?ip='.$ip, false, $context);
    if(!empty($result)){
      $geo = json_decode($result);
      if(!empty($geo->location->data->city)){
        $this->location->setId($geo->location->data->postal_code);
        $this->location->setCity($geo->location->data->city);
        $this->location->setRegion($geo->location->data->region);
      }else{
        $this->location->setId(1);
        $this->location->setCity('Москва');
        $this->location->setRegion('Москва');
      }
    }else{
      $this->location->setId(1);
      $this->location->setCity('Москва');
      $this->location->setRegion('Москва');
    }
    return $this->location;
  }

  public function resolveByCity($city)
  {
    $this->location->setCity($city);
    return $this->location;
  }

  public function getSuggestionsByAddress($address, $limit)
  {
    return $this->location;
  }

  public function getById($id)
  {
    return $this->location;
  }

  public function getDefaultLocation($defaultLocationId)
  {
    return $this->location;
  }

  public function getLocationList(): array
  {
    return [$this->location];
  }

}