<?php

namespace argilla\modules\productExportImport\entity;

use Arr;

class OldParameterList
{
  protected $dataList;

  /**
   * OldParameterList constructor.
   *
   * @param $dataList
   */
  public function __construct($dataList)
  {
    $this->dataList = $this->groupDataByProductAndParameterId($dataList);
  }

  public function cutTextData($productId, $parameterId): ?array
  {
    if( !isset($this->dataList[$productId][$parameterId]) )
      return null;

    $oldVariantData = $this->dataList[$productId][$parameterId];

    unset($this->dataList[$productId][$parameterId]);

    if( empty($this->dataList[$productId]) )
      unset($this->dataList[$productId]);

    return $oldVariantData['text'];
  }

  public function cutVariant($productId, Variant $variant): ?array
  {
    if( isset($this->dataList[$productId][$variant->getParameterId()][$variant->getVariantId()]) )
    {
      $oldVariantData = $this->dataList[$productId][$variant->getParameterId()][$variant->getVariantId()];

      unset($this->dataList[$productId][$variant->getParameterId()][$variant->getVariantId()]);

      if( empty($this->dataList[$productId][$variant->getParameterId()]) )
        unset($this->dataList[$productId][$variant->getParameterId()]);

      if( empty($this->dataList[$productId]) )
        unset($this->dataList[$productId]);

      return $oldVariantData;
    }

    return null;
  }

  public function cutVariantsList($productId, $parameterId): array
  {
    if( isset($this->dataList[$productId][$parameterId]) )
    {
      $oldVariantListData = $this->dataList[$productId][$parameterId];

      unset($this->dataList[$productId][$parameterId]);

      if( empty($this->dataList[$productId]) )
        unset($this->dataList[$productId]);

      return $oldVariantListData;
    }

    return [];
  }

  public function getVariantIdListForDelete()
  {
    $parameterIdList = [];
    array_walk($this->dataList, function ($parametersList) use(&$parameterIdList){
      array_walk($parametersList, function ($list) use(&$parameterIdList) {
        array_walk($list, function ($parameter) use(&$parameterIdList) {
          $parameterIdList[$parameter['id']] = $parameter['id'];
        });
      });
    });
    return $parameterIdList;
  }

  protected function groupDataByProductAndParameterId($parameters)
  {
    $groupedParameters = [];

    array_walk($parameters, function ($parameter) use (&$groupedParameters) {

      if( empty($parameter['variant_id']) )
        $groupedParameters[$parameter['product_id']][$parameter['param_id']]['text'] = $parameter;
      else
        $groupedParameters[$parameter['product_id']][$parameter['param_id']][$parameter['variant_id']] = $parameter;
    });

    return $groupedParameters;
  }
}