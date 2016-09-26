<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 */
class BaseYmlOfferElement
{
  public $availableAttributes = [
    'id',
    'available'
  ];

  public $availableProperties = [
    'url',
    'price',
    'oldprice',
    'currencyId',
    'categoryId',
    'market_category',
    'picture',
    'pickup',
    'delivery-options',
    'name',
    'vendor',
    'vendorCode',
    'description',
    'sales_notes',
    'manufacturer_warranty',
    'country_of_origin',
  ];

  public $publishedProperties = [
    'url',
    'price',
    'oldprice',
    'currencyId',
    'categoryId',
    'market_category',
    'picture',
    'pickup',
    'delivery-options',
    'name',
    'vendor',
    'vendorCode',
    'description',
    'sales_notes',
    'manufacturer_warranty',
    'country_of_origin',
  ];

  protected $attributes;

  protected $properties;

  protected $params = [];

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

  public function setAttribute($name, $value)
  {
    if(!empty($value))
      $this->attributes[$name] = $value;
    return $this;
  }

  public function setProperty($name, $value, $attributes = [])
  {
    $this->properties[$name]['name'] = $name;
    if(!empty($value))
      $this->properties[$name]['value'] = $value;
    if(!empty($attributes))
      $this->properties[$name]['attributes'] = $attributes;
    return $this;
  }

  public function setParam($name, $value)
  {
    $this->params[] = ['name' => 'param', 'value' => $value, 'attributes' => ['name' => $name]];
  }

  public function toXmlElement()
  {
    $this->sort();
    $value = array_merge($this->properties, $this->params);
    return new XmlElement('offer', $value, $this->attributes);
  }

  protected function isAttribute($name)
  {
    return array_key_exists($name, $this->availableAttributes) || in_array($name, $this->availableAttributes);
  }

  protected function isProperty($name)
  {
    return array_key_exists($name, $this->availableProperties) || in_array($name, $this->availableProperties);
  }

  protected function sort()
  {
    uasort($this->properties, function($a, $b){
      $ka = array_search($a['name'], $this->publishedProperties);
      $kb = array_search($b['name'], $this->publishedProperties);
      return $ka > $kb ? 1 : -1;
    });
  }
}