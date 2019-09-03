<?php

namespace argilla\core\jsonLd;

use argilla\core\jsonLd\interfaces\JsonLdElementInterface;
use RuntimeException;
use Yii, Utils;

Yii::import('share.helpers.Utils');

abstract class JsonLdElement implements JsonLdElementInterface
{
  protected $requiredProperties = [];

  protected $excludeProperties = ['requiredProperties', 'excludeProperties'];

  public function validate()
  {
    foreach($this->requiredProperties as $property)
    {
      if( !isset($this->{$property}) )
        throw new RuntimeException("Свойство {$property} обязательное для ".__CLASS__);
    }
  }

  public function getType()
  {
    return Utils::getBaseName(get_class($this));
  }

  public function getFields()
  {
    return $this->getProperties();
  }

  protected function getProperties($noEmpty = true)
  {
    $properties = [];

    foreach(get_object_vars($this) as $propertyName => $property)
    {
      if( in_array($propertyName, $this->excludeProperties) )
        continue;

      if( $noEmpty && empty($property) )
        continue;

      $list = is_array($property) ? $property : [$property];


      $valueList = [];
      foreach($list as $propertyValue)
      {
        if( $propertyValue instanceof JsonLdElementInterface )
          $valueList[] = Jsonld::create($propertyValue);
        else
          $valueList[] = $propertyValue;
      }

      if( count($valueList) == 1 )
        $properties[$propertyName] = reset($valueList);
      else
        $properties[$propertyName] = $valueList;
    }

    return $properties;
  }

}