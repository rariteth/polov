<?php
namespace argilla\core\json;

use CModel, JsonSerializable;
use Arr;

class JsonField extends CModel implements JsonSerializable
{
  public $primaryKey;

  public $position;

  private $parent;

  private $attributes;

  public function __set($name, $value)
  {
    $this->attributes[$name] = $value;
  }

  public function __get($name)
  {
    return Arr::get($this->attributes, $name);
  }

  public function __isset($name)
  {
    if( isset($this->attributes[$name]) )
      return true;

    return false;
  }

  public function setParent($parent)
  {
    $this->parent = $parent;
  }

  public function setParameters($attributes)
  {
    $this->attributes = $attributes;

    if( isset($attributes['position']) )
      $this->position = $attributes['position'];
  }

  public function attributeNames()
  {
    return [];
  }

  public function jsonSerialize()
  {
    return $this->attributes;
  }

  public function getPrimaryKey()
  {
    return $this->primaryKey;
  }

  public function getImage($field = 'image')
  {
    return !empty($this->{$field}) ? '/'.ltrim($this->{$field}, '/') : '';
  }
}