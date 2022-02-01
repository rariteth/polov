<?php
/**
 * Created by ostashev@shogo.ru (19.07.2018 14:42)
 */

namespace argilla\catalog\yml\repository;


use argilla\catalog\yml\entity\ProductParam;

class ProductParamReadRepository
{
  use Repository;
  
  public $paramIds;
  
  /**
   * @param null $conditions
   * @param array $param
   *
   * @return iterable
   * @throws \CException
   * @throws \ReflectionException
   */
  public function getParams($conditions = null, $param = [])
  {
    return $this->fetchParams($conditions, $param);
  }
  
  /**
   * @param null $conditions
   * @param array $param
   *
   * @return iterable
   * @throws \CException
   * @throws \ReflectionException
   */
  private function fetchParams($conditions = null, $param = [])
  {
    $from = '{{product_param}} as param JOIN {{product_param_name}} as pn on(pn.id = param.param_id) LEFT JOIN {{product_param_variant}} as pv on(pv.id = param.variant_id)';
    
    if( !empty($this->paramIds) )
      $conditions .= ' AND param.param_id in('.implode(', ', $this->paramIds).')';
    
    $command = $this->command();
    $command->select('param.*, pn.name as pn_name, pv.name as pv_name');
    $command->from($from);
    $command->where($conditions);
    
    $data = [];
    foreach($command->query() as $row)
    {
      if( empty($row['pn_name']) )
        continue;
      
      $data[$row['product_id']][$row['pn_name']][$row['variant_id']] = (!empty($row['pv_name'])) ? $row['pv_name'] : $row['value'];
      $data[$row['product_id']][$row['pn_name']][$row['variant_id']] = (!empty($row['pv_name'])) ? $row['pv_name'] : $row['value'];
    }
    
    return $data;
  }
}