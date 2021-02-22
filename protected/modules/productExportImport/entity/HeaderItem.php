<?php

namespace argilla\modules\productExportImport\entity;


use argilla\modules\productExportImport\components\data\RelatedField;

class HeaderItem
{
  protected $table;

  protected $fieldName;

  protected $label;

  protected $columnIndex;

  protected $csvHeader;

  protected $relatedFields;

  protected $delimiter;

  public function __construct($fieldName, $table, $label)
  {
    $this->fieldName = $fieldName;
    $this->table = $table;
    $this->label = $label;
  }

  public function __toString()
  {
    return !empty($this->label) ? $this->label : $this->fieldName;
  }

  public function initHeader($columnIndex, $csvHeader)
  {
    $this->columnIndex = $columnIndex;
    $this->csvHeader = $csvHeader;
  }

  /**
   * @return mixed
   */
  public function getColumnIndex()
  {
    return $this->columnIndex;
  }

  /**
   * @return mixed
   */
  public function getFieldName()
  {
    return $this->fieldName;
  }

  /**
   * @return mixed
   */
  public function getTable()
  {
    return $this->table;
  }

  public function getFormattersList()
  {
    return [];
  }

  public function getValidatorsList()
  {
    return [];
  }

  /**
   * @return RelatedField[]
   */
  public function getRelatedFields()
  {
    return $this->relatedFields;
  }

  public function getRelatedField($fieldName)
  {
    return isset($this->relatedFields[$fieldName]) ? $this->relatedFields[$fieldName] : null;
  }

  /**
   * @param RelatedField $relatedField
   *
   * @return HeaderItem
   */
  public function addRelatedField(RelatedField $relatedField)
  {
    $this->relatedFields[$relatedField->getRelatedFieldName()] = $relatedField;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getDelimiter()
  {
    return $this->delimiter;
  }

  /**
   * @param mixed $delimiter
   *
   * @return HeaderItem
   */
  public function setDelimiter($delimiter)
  {
    $this->delimiter = $delimiter;

    return $this;
  }
}