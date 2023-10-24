<?php

namespace argilla\modules\productExportImport\entity;

use BackendActiveRecordTrait;
use BFilterManager;
use CFormModel;

class BExportField extends CFormModel
{
  use BackendActiveRecordTrait;

  public $isNewRecord = false;

  public $id = 2;

  public $primaryKey = 2;
    
    
  public function getFieldMameList(array $force=[])
  {
    if(!empty($force)) return $force;
      
    $filterManager = new BFilterManager();

    if(!($filterList=$filterManager->getFilterList(get_class($this), $this->id, 'BProduct')))
      return null;
        
    return $filterManager->getListByFilterList($filterList);
  }
    

}