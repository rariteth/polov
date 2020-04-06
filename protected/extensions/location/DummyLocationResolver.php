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
    return $this->location;
  }

  public function resolveByCity($city)
  {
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