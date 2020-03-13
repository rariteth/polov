<?php
namespace argilla\modules\remainder\components\filters;

use argilla\core\arr\ArrayFilterInterface;
use argilla\ext\location\LocationObject;
use argilla\modules\remainder\components\Pickpoint;

class PickpointWithLocationFilter implements ArrayFilterInterface
{
  private $location;

  public function __construct(LocationObject $location)
  {
    $this->location = $location;
  }

  public function filter(array &$array): void
  {
    $array = array_filter($array, function (Pickpoint $item) {
      // Пропускаем фильтрацию для центральных складов без привязок
      if( !$item->getWarehouse()->show_for_user && $item->getWarehouse()->city_id )
        return true;

      return $item->getWarehouse()->city_id == $this->location->getId();
    });
  }
}