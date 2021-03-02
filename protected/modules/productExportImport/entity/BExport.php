<?php

namespace argilla\modules\productExportImport\entity;

use BackendActiveRecordTrait;
use BFilterManager;
use CFormModel;

class BExport extends CFormModel
{
  use BackendActiveRecordTrait;

  public $isNewRecord = false;

  public $id = 1;

  public $primaryKey = 1;

  public function getRelatedProductIdList()
  {
    $filterManager = new BFilterManager();

    if( !$filterManager->getFilterList(get_class($this), $this->id, 'BProduct') )
      return null;

    return $filterManager->getProductIdListBySourceModel($this);
  }

  public function countProductForExport()
  {
    $idList = $this->getRelatedProductIdList();

    if( !is_null($idList) )
      return count($idList);

    $count = \Arr::reset(\Yii::app()->db->createCommand()
      ->select('count(id)')
      ->from('{{product}}')
      ->queryColumn());

    return $count;
  }

}