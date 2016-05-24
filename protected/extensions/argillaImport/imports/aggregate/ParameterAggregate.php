<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ParameterAggregate extends AbstractAggregate
{
  protected $parameterAttributesCache;

  public function clearCache()
  {
    $this->parameterAttributesCache = array();
  }

  public function prepareData(array $data)
  {
    $parametersData = array();

    foreach($this->config->getParameterAttributes() as $columnConfig)
    {
      $value = $this->preProcessValue($columnConfig, $data);
      if( empty($value) )
        continue;

      $columnIndex = $this->extractColumnIndex($columnConfig);
      $parameterData = $this->getParameterAttributes($columnIndex);
      $parameterData['value'] = $this->prepareParameterValue($value, $parameterData['type']);

      $parametersData[] = $parameterData;
    }

    return $parametersData;
  }

  public function getBasketParameter($data, $basketParameter)
  {
    $basketParameters = array(
      //'common' => true,
      'key' => $this->config->defaultBasketParameterKey,
      'type' => 'checkbox'
    );

    foreach(array('articul', 'price', 'dump', 'external_id') as $attribute)
    {
      $columnIndex = $this->config->getProductAttributes()[$attribute];
      $basketParameters[$attribute] = $this->dataFilterByAttribute($attribute, $data[$columnIndex]);
    }

    if( preg_match('/([А-Яа-я\s]+):(.+)/u', $data[$basketParameter], $matches) )
    {
      $basketParameters['name'] = trim($matches[1]);
      $basketParameters['value'] = trim($this->prepareParameterValue($matches[2], $basketParameters['type']));
    }

    return $basketParameters;
  }

  protected function getParameterAttributes($columnIndex)
  {
    if( !isset($this->parameterAttributesCache[$columnIndex]) )
    {
      if( preg_match('/(.*):(checkbox|text|select|radio)/ui', $this->header[$columnIndex], $matches) )
      {
        $this->parameterAttributesCache[$columnIndex] = array(
          'name' => $matches[1],
          'type' => $matches[2]
        );
      }
      else
      {
        $this->parameterAttributesCache[$columnIndex] = array(
          'name' => $this->header[$columnIndex],
          'type' => $this->config->defaultParameterType
        );
      }

      if( $index = array_search($columnIndex, $this->parameterCommon) )
      {
        $this->parameterAttributesCache[$columnIndex]['common'] = true;
      }
    }

    return $this->parameterAttributesCache[$columnIndex];
  }

  protected function prepareParameterValue($value, $type = null)
  {
    if( isset($type) && $type != 'text' && strpos($value, $this->config->parameterVariantsDelimiter) !== false )
      $value = explode($this->config->parameterVariantsDelimiter, $value);

    if( is_array($value) )
    {
      array_map(array($this, 'clearParameter'), $value);

      return $value;
    }

    return $this->clearParameter($value);
  }

  protected function clearParameter($value)
  {
    return trim($value);
  }
}