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

  protected function preProcessValue($columnConfig, $data)
  {
    if( !isset($data[$this->extractColumnIndex($columnConfig)]) )
      return '';

    $value = $data[$this->extractColumnIndex($columnConfig)];

    if( empty($value) && isset($columnConfig['defaultValue']) )
    {
      $value = $columnConfig['defaultValue'];
    }
    if( isset($columnConfig['value']) )
    {
      $value = $columnConfig['value'];
    }
    if( isset($columnConfig['callback']) && is_callable($columnConfig['callback']) )
    {
      $value = $columnConfig['callback']($value, $data);
    }

    return $value;
  }

  protected function extractColumnIndex($columnConfig)
  {
    return is_array($columnConfig) ? Arr::get($columnConfig, 0) : $columnConfig;
  }

  protected function dataFilterByAttribute($attribute, $value)
  {
    switch($attribute)
    {
      case 'price':
      case 'price_old':
        $value = PriceHelper::clear($value);
        break;

      case 'url':
        $value = Utils::translite($value);
        break;

      case 'section_id':
        $value = empty($value) ? '[не задано]' : $value;
        break;

      case 'dump':
        $value = intval(intval($value) > 0);
        break;
    }

    return $value;
  }
}