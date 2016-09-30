<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BaseOfferXmlElement implements IXmlElement
{
  /** @var  string Имя элементы */
  protected $name = 'offer';

  /** @var  array массив аттрибутов */
  protected $attributes = [];

  /** @var  array | null массив значений */
  protected $properties = null;

  /**
   * @param $name
   * @return $this
   */
  public function setName($name = 'offer')
  {
    $this->name = $name;
    return $this;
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
    
    $this->properties[] = [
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
}