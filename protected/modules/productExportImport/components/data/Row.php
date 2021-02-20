<?php

namespace argilla\modules\productExportImport\components\data;

class Row
{
  protected $cells;

  protected $rowIndex;

  public function __construct($rowIndex = null)
  {
    $this->rowIndex = $rowIndex;
  }

  public function createCell($value, $columnIndex)
  {
    $cell = new Cell($value);
    $this->cells[$columnIndex] = $cell;
  }

  /**
   * @return null
   */
  public function getRowIndex()
  {
    return $this->rowIndex;
  }

  public function getCells()
  {
    return $this->cells;
  }

  public function getCellByColumnIndex($columnIndex): Cell
  {
    return $this->cells[$columnIndex];
  }
}