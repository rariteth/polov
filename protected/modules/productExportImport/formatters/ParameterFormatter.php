<?php

namespace argilla\modules\productExportImport\formatters;

use argilla\modules\productExportImport\components\data\Cell;
use argilla\modules\productExportImport\components\data\Variant;

class ParameterFormatter
{
  public function formatRowsArray(array $rowArray)
  {
    array_walk($rowArray, function (array $cellsArray) {
      $this->formatCellsArray($cellsArray);
    });
  }

  public function formatCellsArray(array $cellsArray)
  {
    array_walk($cellsArray, function (Cell $cell) {
      $this->formatCell($cell);
    });
  }

  protected function formatCell(Cell $cell)
  {
    if( $cell->getHeaderItem()->isProductId() )
      return;

    if($cell->getHeaderItem()->getType() == "text")
    {
      //$cell->setFormattedValue($cell->getFormattedValue());
      return;
    }

    if( empty($cell->getFormattedValue()) )
    {
      $cell->setFormattedValue([]);
      return;
    }

    $values = explode($cell->getHeaderItem()->getDelimiter(), $cell->getFormattedValue());
    if( !is_array($values) )
      $values = [$values];

    $variants = array_map(function ($value) use($cell){
      return new Variant(trim($value), $cell->getHeaderItem()->getFieldName());
    }, $values);
    $cell->setFormattedValue($variants);
  }
}