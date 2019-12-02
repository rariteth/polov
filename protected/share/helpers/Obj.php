<?php
namespace argilla\share\helpers;

class Obj
{
  public static function extract($object, $properties, $default = null, $filterEmpty = true)
  {
    if( empty($object) )
      return [];

    $arrayList = [];

    foreach($properties as $property)
    {
      try
      {
        $arrayList[$property] = $object->{$property};
      }
      catch(\Exception $exception)
      {
        $arrayList[$property] = $object->{$property};
      }
    }

    return $filterEmpty ? static::filterEmptyArrayValue($arrayList) : $arrayList;
  }

  private static function filterEmptyArrayValue(array $arrayList)
  {
    return array_filter($arrayList, function ($item) {
      return !empty($item);
    });
  }
}