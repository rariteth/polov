<?php

namespace argilla\modules\productExportImport\repositories;

use Arr;
use CDbCriteria;
use DaoParameter;

class ParameterRepository
{
  protected $dao;

  public function __construct()
  {
    $this->dao = new DaoParameter();
  }

  public function getParametersNameList(): array
  {
    $criteria = new CDbCriteria();
    $criteria->addCondition('parent > 1');
    $criteria->addCondition('visible = 1');
    $criteria->order = 'IF(position=0, 1, 0), position ASC';
    $parameterNames = $this->dao->getParametersNameByCriteria($criteria);
    return $parameterNames;
  }

  public function getParametersForExport($parameterNameIdList, $productIdList)
  {
    $data = $this->dao->getParametersByAttributes(['param_id' => $parameterNameIdList, 'product_id' => $productIdList]);

    $variantIdList = [];

    $groupedData = [];
    foreach($data as $datum)
    {
      if( isset($datum['variant_id']) )
      {
        $variantIdList[$datum['variant_id']] = $datum['variant_id'];
        $groupedData[$datum['product_id']][$datum['param_id']][$datum['variant_id']] = $datum['variant_id'];
      }
      else
      {
        $groupedData[$datum['product_id']][$datum['param_id']]['value'] = $datum['value'];
      }
    }

    $this->setVariants($groupedData, $variantIdList);

    return $groupedData;
  }

  protected function setVariants(&$groupedData, $variantIdList)
  {
    if(empty($variantIdList))
      return;

    $variantsList = Arr::indexBy($this->dao->getVariantsByAttributes(['id' => $variantIdList]), 'id');

    array_walk($groupedData, function (&$groutedByProductList) use($variantsList) {
      array_walk($groutedByProductList, function (&$parametersList) use($variantsList) {
        array_walk($parametersList, function (&$value, $key) use($variantsList) {
          if( $key == 'value' )
            return;
          $value = Arr::get(Arr::get($variantsList, $key, []), 'name');
        });
      });
    });
  }
}