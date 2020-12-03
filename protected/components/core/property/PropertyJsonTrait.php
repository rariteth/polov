<?php

namespace argilla\core\property;

trait PropertyJsonTrait
{
  private $properties;

  public function setPropertiesFromJson(string $json): void
  {
    $this->properties = empty($json) ? [] : json_decode($json, true);
  }

  public function getPropertiesJson(): string
  {
    return json_encode($this->properties);
  }
}