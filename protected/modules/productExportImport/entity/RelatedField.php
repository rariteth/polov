<?php

namespace argilla\modules\productExportImport\entity;

use argilla\modules\productExportImport\components\data\DataHelper;
use Arr;

class RelatedField
{
  protected $relatedFieldName;

  protected $table;

  protected $allowAddNew = false;

  protected $dataHelper;

  /**
   * RelatedField constructor.
   *
   * @param $relatedFieldName
   * @param $table
   * @param bool $allowAddNew
   */
  public function __construct($relatedFieldName, $table, bool $allowAddNew)
  {
    $this->relatedFieldName = $relatedFieldName;
    $this->table = $table;
    $this->allowAddNew = $allowAddNew;
    $this->dataHelper = DataHelper::getInstance();
  }

  /**
   * @return mixed
   */
  public function getTable()
  {
    return $this->table;
  }

  /**
   * @return bool
   */
  public function isAllowAddNew(): bool
  {
    return $this->allowAddNew;
  }

  /**
   * @return mixed
   */
  public function getRelatedFieldName()
  {
    return $this->relatedFieldName;
  }

  public function getValue($fieldPrimaryKeyValue, $primaryKey = 'id', $fieldName = 'name')
  {
    return Arr::get($this->getRelatedData($primaryKey), $fieldPrimaryKeyValue, [$fieldName => ''])[$fieldName];
  }

  public function getPrimaryKey($value, $primaryKey = 'id', $fieldName = 'name')
  {
    return Arr::get($this->getRelatedData($fieldName), $value, [$primaryKey => ''])[$primaryKey];
  }


  protected function getRelatedData($primaryKey): array
  {
    static $data;

    $index = $this->table.$primaryKey;
    if( !isset($data[$index]) )
      $data[$index] = Arr::indexBy($this->dataHelper->getRelatedData($this->getTable()), $primaryKey);

    return $data[$index];
  }

}