<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ImportDataProcessor
{
  public $propertyDelimiter = '@';

  public $assigner = ':';

  public function process(ConfigAttribute $configAttribute, $data)
  {
    $index = $configAttribute->getIndex();
    $filter = $this->createFilter($configAttribute->getProperties());

    $value = isset($data[$index]) ? $data[$index] : '';

    if( !$filter )
      return $value;

    if( isset($filter['replace']) )
    {
      list($from, $to) = explode('->', $filter['replace']);
      $value = strtr($value, array($from => $to));
    }
    if( empty($value) && isset($filter['defaultValue']) )
    {
      $value = $filter['defaultValue'];
    }
    if( isset($filter['value']) )
    {
      $value = $filter['value'];
    }
    if( isset($filter['callback']) && is_callable($filter['callback']) )
    {
      $value = $filter['callback']($value, $data);
    }
    if( isset($filter['price']) )
    {
      $value = PriceHelper::clear($value);
    }
    if( isset($filter['url']) )
    {
      $value = Utils::translite($value);
    }
    if( isset($filter['int']) )
    {
      $value = intval($value);
    }
    if( isset($filter['isset']) )
    {
      $value = intval(!empty($value));
    }
    if( isset($filter['prefix']) )
    {
      $value = $filter['prefix'].$value;
    }

    return $value;
  }

  /*public function process($columnConfig, $data)
  {
    list($attribute, $filter) = $this->extractAttribute($columnConfig);

    $value = isset($data[$attribute]) ? $data[$attribute] : '';

    if( !$filter )
      return $value;

    if( empty($value) && isset($filter['defaultValue']) )
    {
      $value = $filter['defaultValue'];
    }
    if( isset($filter['value']) )
    {
      $value = $filter['value'];
    }
    if( isset($filter['callback']) && is_callable($filter['callback']) )
    {
      $value = $filter['callback']($value, $data);
    }
    if( isset($filter['price']) )
    {
      $value = PriceHelper::clear($value);
    }
    if( isset($filter['url']) )
    {
      $value = Utils::translite($value);
    }
    if( isset($filter['int']) )
    {
      $value = intval($value);
    }

    return $value;
  }*/

  /**
   * @param $string
   *
   * @return ColumnProperty[]|null
   */
  public function extractColumnProperty($string)
  {
    if( strpos($string, $this->propertyDelimiter) !== false )
    {
      $data = explode($this->propertyDelimiter, $string);
      $attribute = Arr::cut($data, 0);

      $columnProperty = array($attribute);

      foreach($data as $item)
      {
        $data = explode($this->assigner, $item);
        $filter = Arr::get($data, 0);
        $value = Arr::get($data, 1);

        if( isset($value) )
          $columnProperty[$filter] = $value;
        else
          $columnProperty[] = $filter;
      }

      return $columnProperty;
    }

    return null;
  }

  protected function createFilter($properties)
  {
    if( empty($properties) )
      return null;

    $filter = array();
    foreach($properties as $key => $value)
    {
      if( is_numeric($key) )
        $filter[$value] = $value;
      else
        $filter[$key] = $value;
    }

    return $filter ;
  }
}