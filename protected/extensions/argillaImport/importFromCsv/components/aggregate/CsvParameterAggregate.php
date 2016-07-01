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
    $parametersData = array();

    /**
     * @var ParamContainer $paramContainer
     */
    foreach($this->configAttrList->getConfigAttributes() as $columnIndex => $paramContainer)
    {
      if( empty($data[$columnIndex]) )
        continue;

      $newParamContainer = clone $paramContainer;
      $newParamContainer->setValue($data[$columnIndex]);
      $parametersData[] = $newParamContainer;
    }

    return $parametersData;
  }
}