<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BaseOfferXmlElement implements IXmlElement
{
  /** @var array Список разрешенных аттрибутов */
  public $availableAttributes = [];

  /** @var array Список разрешенных значений */
  public $availableProperties = [];

  /** @var  string Имя элементы */
  protected $name = 'offer';

  /** @var  array массив аттрибутов */
  protected $attributes = [];

  /** @var  array | null массив значений */
  protected $properties = null;

  public function set($name, $value)
  {
    $method = 'set' . ucfirst($name);
    if(method_exists($this, $method)) {
      return call_user_func_array([$this, $method], is_array($value) ? $value : [$value]);
    }
    if($this->isAttribute($name)) {
      return $this->setAttribute($name, $value);
    }
    if($this->isProperty($name)) {
      return $this->setProperty($name, $value);
    }
    throw new Exception('\$name can\'t be set in ' . __CLASS__);
  }

  public function getName()
  {
    return $this->name;
  }

  public function setAttribute($name, $value = null)
  {
    $this->attributes[$name] = $value;
    return $this;
  }

  public function getAttributes()
  {
    return $this->attributes;
  }

  public function setProperty($name, $value = null, $attributes = [])
  {
    if($value === false)
      return $this;
    
    $this->properties[$name] = [
      'name' => $name,
      'value' => $value,
      'attributes' => $attributes,
    ];
    return $this;
  }

  public function setValue($name, $value = null, $attributes = [])
  {
    return $this->setProperty($name, $value, $attributes);
  }

  public function getValue()
  {
    return $this->properties;
  }

  public function isAttribute($name)
  {
    return array_key_exists($name, $this->availableAttributes) || in_array($name, $this->availableAttributes);
  }

  public function isProperty($name)
  {
    return array_key_exists($name, $this->availableProperties) || in_array($name, $this->availableProperties);
  }

  /**
   * @alias self::isAttribute($name)
   * @param $name
   * @return bool
   */
  public function attributeOffsetExist($name)
  {
    return $this->isAttribute($name);
  }

  /**
   * @alias self::isProperty($name)
   * @param $name
   * @return bool
   */
  public function propertyOffsetExist($name)
  {
    return $this->isProperty($name);
  }
}