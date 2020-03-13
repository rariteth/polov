<?php
namespace argilla\modules\remainder\components\filters;

use argilla\core\arr\ArrayFilterInterface;
use argilla\ext\location\LocationObject;
use argilla\modules\remainder\components\Pickpoint;

class PickpointWithoutLocationFilter implements ArrayFilterInterface
{
  private $location;

  public function __construct(LocationObject $location)
  {
    $this->location = $location;
  }

  public function filter(array &$array): void
  {
    $array = array_filter($array, function (Pickpoint $item) {
      return $item->getWarehouse()->city_id != $this->location->getId();
    });
  }
}