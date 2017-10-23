<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class FilterData extends CModel implements JsonSerializable
{
  public $primaryKey;

  /**
   * @var BFacetParameter
   */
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
  }

  public function attributeNames()
  {
    return [];
  }

  public function jsonSerialize()
  {
    return $this->attributes;
  }
}