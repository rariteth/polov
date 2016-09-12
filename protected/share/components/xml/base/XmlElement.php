<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 * XmlElement инкапсулирует логику работы над элементами (тегами)
 * xml документа
 * // <level max-depth='16', active='on'>уровень</level>
 * $element = new XmlElement()
 * $element->setName('level')->setValue('уровень')->setAttributes(['max-depth' => '16', 'active' => 'on']);
 * $element->toArray(); // ['name' => 'level', 'value' => 'уровень', 'attributes' => ['max-depth' => '16', 'acrive' => 'on']]
 */
class XmlElement
{
  /** @var  string Имя элемента */
  protected $name;

  /** @var  string | array | XmlElement[] */
  protected $value = [];

  /** @var  array | null */
  protected $attributes;

  public function __construct($name = null, $value = null, $attributes = null, $defaultValue = null)
  {
    if( $name !== null )
    {
      $this->setName($name);
    }

    if( $value !== null )
    {
      $this->setValue($value);
    }
    else if( $defaultValue !== null )
    {
      $this->setValue($defaultValue);
    }

    if( $attributes !== null )
    {
      $this->setAttributes($attributes);
    }
  }

  public function getName()
  {
    return $this->name;
  }

  public function setName($value)
  {
    $this->name = $value;

    return $this;
  }

  public function setValue($value)
  {
    if( is_array($value) )
    {
      $key = isset($value['name']) ? $value['name'] : json_encode($value);
      $this->addValue($key, $value);

      return $this;
    }

    if( $value instanceof XmlElement )
    {
      $this->addValue($value->getName(), $value);

      return $this;
    }

    $this->value = $value;

    return $this;
  }

  public function getAttributes()
  {
    return $this->attributes;
  }

  public function setAttributes($attributes)
  {
    foreach($attributes as $attribute => $value)
    {
      $this->setAttribute($attribute, $value);
    }

    return $this;
  }

  public function getAttribute($name)
  {
    return isset($this->attributes[$name]) ? $this->attributes[$name] : null;
  }

  public function setAttribute($name, $value)
  {
    $this->attributes[$name] = $value;

    return $this;
  }

  public function addValue($key, $value)
  {
    if( is_array($this->value) )
    {
      $this->value[$key] = $value;
    }

    return $this;
  }

  public function getValue()
  {
    return $this->value;
  }

  public function toArray()
  {
    $element = [];

    $element['name'] = $this->getName();

    if( !empty($this->value) )
      $element['value'] = $this->getValue();

    if( !empty($this->attributes) )
      $element['attributes'] = $this->getAttributes();

    return $element;
  }
}