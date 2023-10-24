<?php

namespace argilla\modules\productExportImport\repositories;

use argilla\modules\productExportImport\components\data\DataHelper;
use argilla\modules\productExportImport\entity\OldParameterList;
use argilla\modules\productExportImport\entity\RowsList;
use argilla\modules\productExportImport\formatters\ParameterFormatter;
use DaoOfferParameter;

class ParameterOfferRepository extends ParameterRepository implements RepositoryInterface
{
  protected $dao;

  protected $table = 'product_param_name';

  protected $formatter;

  public function __construct()
  {
    $this->dao = new DaoOfferParameter();
    $this->formatter = new ParameterFormatter();
  }
        
    
  protected function createParameterData(&$writeData, $parameterId, $offerId, $value, $oldParameter = null,  $textType = false)
  {
    $data = [
      'offer_id' => $offerId,
      'param_id' => $parameterId,
      'variant_id' => null,
      'value' => null
    ];

    if( $textType )
      $data['value'] = $value;
    else
    {
      $data['variant_id'] = $value;
    }


    if( $oldParameter )
    {
      $data = DataHelper::getInstance()->mergeColumn($data, $oldParameter);
      if(!$data)
        return;
    }

    // Фильтруем пустые текстрвые параметры
    if( $textType && empty($data['id']) && empty($value) )
      return;

    //фальтр дублей через индекс
    $index = implode('|', $data);

    // to-do: Если данные не поменялись, пропускать
    $writeData[$index] = $data;
  }

  protected function createOldParameterList($arrayRows) :OldParameterList
  {
    $offerIdList = array_map(function ($cellRows) {
      /** @var Cell[] $cellRows */
      return $cellRows['id']->getFormattedValue();
    }, $arrayRows);

    return new OldParameterList($this->dao->getParametersByAttributes(['offer_id' => $offerIdList]));
  }

  public function getParametersForExport($parameterNameIdList, $offerIdList)
  {
    $data = $this->dao->getParametersByAttributes(['param_id' => $parameterNameIdList, 'offer_id' => $offerIdList]);

    $variantIdList = [];

    $groupedData = [];
    foreach($data as $datum)
    {
      if( !empty($datum['variant_id']) )
      {
        $variantIdList[$datum['variant_id']] = $datum['variant_id'];
        $groupedData[$datum['offer_id']][$datum['param_id']][$datum['variant_id']] = $datum['variant_id'];
      }
      else
      {
        $groupedData[$datum['offer_id']][$datum['param_id']]['value'] = $datum['value'];
      }
    }

    $this->setVariants($groupedData, $variantIdList);

    return $groupedData;
  }


}