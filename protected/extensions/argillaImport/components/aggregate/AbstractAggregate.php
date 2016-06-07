<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractAggregate
{
  /**
   * @var AbstractAggregatorConfig
   */
  protected $config;

  public function __construct(AbstractAggregatorConfig $config)
  {
    $this->config = $config;
  }

  public abstract function prepareData(array $data);

  protected function processValue($columnConfig, $data)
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
  }

  protected function extractAttribute($columnConfig)
  {
    if( !is_array($columnConfig) )
      return array($columnConfig, null);

    $out = array(Arr::cut($columnConfig, 0));

    $filter = array();
    foreach($columnConfig as $key => $value)
    {
      if( is_numeric($key) )
        $filter[$value] = $value;
      else
        $filter[$key] = $value;
    }

    $out[1] = $filter;

    return $out ;
  }
}