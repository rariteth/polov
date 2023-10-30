<?php

namespace argilla\modules\productExportImport\entity;


use argilla\modules\productExportImport\entity\Options;
use argilla\modules\productExportImport\entity\RelatedField;
use argilla\modules\productExportImport\formatters\CellFormatterInterface;
use argilla\modules\productExportImport\formatters\FormatterCellInterface;
use argilla\modules\productExportImport\formatters\RowFormatterInterface;

class HeaderItem
{
  protected $table;

  protected $fieldName;

  protected $label;

  protected $columnIndex;

  protected $csvHeader;

  protected $relatedFields;

  protected $delimiter;

  protected $formattersList = [];

  protected $type;

  protected $options;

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

  /**
   * @return CellFormatterInterface[]
   */
  public function getCellFormattersList()
  {
    return array_filter($this->formattersList, function ($formatter) {
      return $formatter instanceof CellFormatterInterface;
    });
  }

  /**
   * @return RowFormatterInterface[]
   */
  public function getRowFormattersList()
  {
    return array_filter($this->formattersList, function ($formatter) {
      return $formatter instanceof RowFormatterInterface;
    });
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

  public function getRelatedField($fieldName): ?RelatedField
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

  /**
   * @param CellFormatterInterface|RowFormatterInterface $formatter
   */
  public function addFormatter($formatter)
  {
    $this->formattersList[] = $formatter;
  }

  /**
   * @return mixed
   */
  public function getLabel()
  {
    return $this->label;
  }

  /**
   * @param mixed $label
   *
   * @return HeaderItem
   */
  public function setLabel($label)
  {
    $this->label = $label;

    return $this;
  }


  /**
   * @param mixed $fieldName
   *
   * @return HeaderItem
   */
  public function setFieldName($fieldName)
  {
    $this->fieldName = $fieldName;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getType()
  {
    return $this->type;
  }

  /**
   * @param mixed $type
   *
   * @return HeaderItem
   */
  public function setType($type)
  {
    $this->type = $type;

    return $this;
  }

  public function isProductId()
  {
    return $this->getFieldName() == 'id';
  }

  public function setOptions(array $options)
  {
    $this->options = new Options($options);
  }

  public function options(): Options
  {
    return $this->options;
  }
}