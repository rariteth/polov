<?php

namespace argilla\modules\productExportImport\components\data;

class Row
{
  protected $cells;

  protected $rowIndex;

  /** @var RowsList */
  protected $rowListLink;

  public function __construct($rowIndex = null, $rowListLink)
  {
    $this->rowIndex = $rowIndex;
    $this->rowListLink = $rowListLink;
  }

  public function createCell($value, $columnIndex)
  {
    $cell = new Cell($value, $this->rowListLink->getHeaderConfig()->getHeaderItem($columnIndex));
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

}