<?php

namespace argilla\modules\productExportImport\entity;

class Row
{
  protected $cells;

  protected $rowIndex;

  /** @var RowsList */
  protected $rowListLink;

  protected $errors = [];

  public function __construct($rowIndex = null, $rowListLink)
  {
    $this->rowIndex = $rowIndex;
    $this->rowListLink = $rowListLink;
  }

  public function createCell($value, $columnIndex)
  {
      
    if(!$this->rowListLink->getHeaderConfig()->getHeaderItem($columnIndex)) return;
    $cell = new Cell($value, $this->rowListLink->getHeaderConfig()->getHeaderItem($columnIndex), $this);
    $this->cells[$columnIndex] = $cell;
    
  }

  /**
   * @return null
   */
  public function getRowIndex()
  {
    return $this->rowIndex;
  }

  /**
   * @return Cell[]
   */
  public function getCells(): array
  {
    return $this->cells;
  }

  public function getCellByColumnIndex($columnIndex): ?Cell
  {
    return isset($this->cells[$columnIndex]) ? $this->cells[$columnIndex] : null;
  }

  /**
   * @return RowsList
   */
  public function getRowList(): RowsList
  {
    return $this->rowListLink;
  }

  public function error(Error $error)
  {
    $error->setRowIndex($this->getRowIndex());
    $this->rowListLink->getStats()->errors($error);
    $this->errors[] = $error;
  }

  public function hasErrors()
  {
    return !empty($this->errors);
  }
}