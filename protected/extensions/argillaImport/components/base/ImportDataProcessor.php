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

  public $tempDelimiter = '`';

  public function process(ConfigAttribute $configAttribute, $data)
  {
    $index = $configAttribute->getIndex();
    $filter = $this->createFilter($configAttribute->getProperties());

    $value = isset($data[$index]) ? $data[$index] : '';

    if( !$filter )
      return $value;

    if( isset($filter['replace']) )
    {
      $items = explode(',', $filter['replace']);
      $replace = array();
      foreach($items as $item)
      {
        list($from, $to) = explode('->', $item);
        $replace[$from] = $to;
      }
      $value = strtr($value, $replace);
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
    if( isset($filter['call']) )
    {
      $helper = GlobalConfig::instance()->rootPath.'/protected/site/import/helper.php';
      if(file_exists($helper))
      {
        require_once $helper;
        $value =  $filter['call']($value,$data);
      }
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
    if( isset($filter['template']) )
    {
      $value = ViewHelper::replace($filter['template'], array('value' => $value));
    }
    if( isset($filter['formatDate']) )
    {
      $value = DateTime::createFromFormat($filter['formatDate'], $value)->format('Y-m-d H:i:s');
    }
    if( isset($filter['valueDelimiter']) )
    {
      $value = $this->sliceValues($value, $filter['valueDelimiter']);
    }


    return $value;
  }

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
        $item = strtr($item, ['\:' => $this->tempDelimiter]);
        $data = explode($this->assigner, $item);
        $filter = Arr::get($data, 0);
        $value = Arr::get($data, 1);
        $value = strtr($value, [$this->tempDelimiter => ':']);

        if( isset($value) )
          $columnProperty[$filter] = $value;
        else
          $columnProperty[] = $filter;
      }

      return $columnProperty;
    }

    return null;
  }

  public function getHelpString()
  {
    $help = array(
      'url',
      'defaultValue:value',
      'value:value',
      'price',
      'int',
      'replace:from->to,from2->to2',
      'template:begin{value}end',
      'isset',
      'formatDate:inputFormat',
      'prefix:value',
      'valueDelimiter:";"',
      'call:replaceUnit(вызов функции из файла /protected/site/import/helper.php передается $value, $data)'
    );

    return implode('|', $help);
  }

  protected function sliceValues($value, $valueDelimiter)
  {
    if( is_array($value) )
      return $value;

    $valueDelimiter = strtr($valueDelimiter, ['"' => '']);

    if( !empty($valueDelimiter) )
    {
      $values = explode($valueDelimiter, $value);
      foreach($values as $key => $valueItem)
        $values[$key] = trim($valueItem);

      return $values;
    }

    return [$value];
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