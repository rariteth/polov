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
    $this->sxgeo = new SxGeo();
    $data = $this->sxgeo->getCityFull($ip);
    if(!empty($data)){
      $this->location->setId($data['city']['id']);
      $this->location->setCity($data['city']['name_ru']);
      $this->location->setRegion($data['region']['name_ru']);
    }
    else{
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