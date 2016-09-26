<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class XmlElement implements IXmlElement
{
  /** @var  string */
  private $name;

  /** @var  mixed */
  private $value = [];

  /** @var array  */
  private $attributes = [];

  /**
   * @param $name
   * @param null $value
   * @param array $attributes
   * @return static
   */
  public static function create($name, $value = null, array $attributes = [])
  {
    return new static($name, $value, $attributes);
  }

  /**
   * XmlElement constructor.
   *
   * @param $name
   * @param $value
   * @param array $attributes
   */
  public function __construct($name, $value = null, array $attributes = [])
  {
    $this->setName($name)->setValue($value)->setAttributes($attributes);
  }

  /**
   * @param mixed $name
   */
  public function setName($name)
  {
    $this->name = $name;
    return $this;
  }

  /**
   * @param mixed $value
   */
  public function setValue($value)
  {
    if ($value instanceof IXmlElement || is_array($value)) {
      $this->value[] = $value;
    };

    $this->value = $value;
    return $this;
  }

  public function setAttribute($name, $value)
  {
    $this->attributes[$name] = $value;
    return $this;
  }
  /**
   * @param array $attributes
   */
  public function setAttributes(array $attributes)
  {
    foreach($attributes as $name => $value)
      $this->setAttribute($name, $value);
    return $this;
  }

  /**
   * @return mixed
   */
  public function getName()
  {
    return $this->name;
  }

  /**
   * @return mixed
   */
  public function getValue()
  {
    return $this->value;
  }

  public function getAttribute($attribute, $default = null)
  {
    return isset($this->attributes[$attribute]) ? $this->attributes[$attribute] : $default;
  }

  /**
   * @return array
   */
  public function getAttributes()
  {
    return $this->attributes;
  }
}