<?php

namespace argilla\modules\productExportImport\components\data;

class RelatedField
{
  protected $fieldName;

  protected $table;

  protected $allowAddNew = false;

  /**
   * RelatedField constructor.
   *
   * @param $fieldName
   * @param $table
   * @param bool $allowAddNew
   */
  public function __construct($fieldName, $table, bool $allowAddNew)
  {
    $this->fieldName = $fieldName;
    $this->table = $table;
    $this->allowAddNew = $allowAddNew;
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
  public function getFieldName()
  {
    return $this->fieldName;
  }

}