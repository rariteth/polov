<?php

namespace argilla\modules\productExportImport\entity;

use BackendActiveRecordTrait;
use CFormModel;

class BImport extends CFormModel
{
  use BackendActiveRecordTrait;

  public $isNewRecord = false;

  public $id = 1;

  public $primaryKey = 1;

  public $file;

/*  public function rules()
  {
    return [
      ['file', 'file', 'types' => 'csv', 'allowEmpty' => false],
    ];
  }*/
}