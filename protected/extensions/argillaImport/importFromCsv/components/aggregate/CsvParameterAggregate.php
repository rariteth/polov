<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CsvParameterAggregate extends ParameterAggregate
{
  /**
   * @param array $data
   *
   * @return array
   */
  public function prepareData(array $data)
  {
    $paramData = Arr::extractColumns($data, array_keys($this->configAttrList->getConfigAttributes()));
    $mergedData = Arr::isNested($paramData) ? Arr::mergeByColumn($paramData) : $paramData;

    $parametersData = array();

    /**
     * @var ParamContainer $paramContainer
     */
    foreach($this->configAttrList->getConfigAttributes() as $columnIndex => $paramContainer)
    {
      if( empty($mergedData[$columnIndex]) )
        continue;

      $values= $this->sliceValues($mergedData[$columnIndex], $paramContainer);

      foreach($values as $value)
      {
        $newParamContainer = clone $paramContainer;
        $newParamContainer->setValue($value);
        $parametersData[] = $newParamContainer;
      }
    }

    return $parametersData;
  }

  protected function sliceValues($value, ParamContainer $paramContainer)
  {
    /**
     * Для параметров собранных из нескольких строк, например в выгрузках csv из bitrix
     */
    if( is_array($value) )
      return $value;

    if( $valueDelimiter = $paramContainer->getValueDelimiter() )
    {
      $values = explode($valueDelimiter, $value);
      foreach($values as $key => $valueItem)
        $values[$key] = trim($valueItem);

      return $values;
    }

    return [$value];
  }
}