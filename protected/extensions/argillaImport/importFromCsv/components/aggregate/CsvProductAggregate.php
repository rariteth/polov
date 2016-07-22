<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CsvProductAggregate extends ProductAggregate
{
  public function prepareData(array $data)
  {
    $productsData = Arr::extractColumns($data, $this->configAttrList->getIndexList());
    $mergedData = Arr::isNested($productsData) ? Arr::mergeByColumn($productsData) : $productsData;

    return parent::prepareData($mergedData);
  }
}