<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class RemaindersAggregate extends AbstractAggregate
{
  protected $warehousesAttributeList;

  public function setWarehouseAttributeList(ConfigAttributeList $configAttrList)
  {
    $this->warehousesAttributeList = $configAttrList;
  }

  /**
   * @param array $data
   *
   * @return array
   */
  public function prepareData(array $data)
  {
    $preparedData = array();

    if( !Arr::isNested($data) )
      $data = array($data);

    foreach($data as $remainder)
    {
      $preparedData = CMap::mergeArray($preparedData, $this->extractDataByAttributeList($this->configAttrList, $remainder));
    }

    $validData = [];

    foreach($preparedData as $index => $datum)
    {
      if( !empty($datum['warehouse_sync_id']) )
        $validData[$index] = $datum;
    }

    return $validData;
  }

  public function prepareWarehouses(array $data)
  {
    return $this->extractDataByAttributeList($this->warehousesAttributeList, $data);
  }

  protected function extractDataByAttributeList(ConfigAttributeList $attributeList, $data)
  {
    $attributes = array();

    foreach($data as $index => $item)
    {
      foreach($attributeList->getConfigAttributes() as $configAttribute)
      {
        $attributes[$index][$configAttribute->getAttribute()] = $item[$configAttribute->getIndex()];
      }
    }

    return $attributes;
  }
}