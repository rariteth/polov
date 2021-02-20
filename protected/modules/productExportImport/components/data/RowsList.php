<?php

namespace argilla\modules\productExportImport\components\data;

use argilla\modules\productExportImport\components\HeaderConfig;
use League\Event\Emitter;

class RowsList extends Emitter
{
  const EVENT_CLEAR = 'clear';

  protected $rows;

  /** @var HeaderConfig */
  protected $headerConfig;

  public function setHeaderConfig($headerConfig)
  {
    $this->headerConfig = $headerConfig;
  }

  public function add(Row $data)
  {
    $this->rows[] = $data;
  }

  public function clear()
  {
    $this->emit(self::EVENT_CLEAR);
    $this->rows = [];
  }

  public function getRows()
  {
    return $this->rows;
  }

  public function getFilteredByTable($table)
  {
    return $this->getFilteredRowsList($table);
  }

  protected function getFilteredRowsList($table)
  {
    $list = $this->getRows();
    return array_map(function (Row $row) use($table) {
      return $this->getFilteredRow($row, $table);
    }, $list);
  }

  protected function getFilteredRow(Row $row, $table)
  {
    $columnIndexList = $this->headerConfig->getColumnIndexListByTable($table);
    $filteredRows = [];

    array_walk($columnIndexList, function ($columnIndex) use(&$filteredRows, $row) {
      $fieldName =  $this->headerConfig->getHeaderItem($columnIndex)->getFieldName();
      $value = $row->getCellByColumnIndex($columnIndex);

      $filteredRows[$fieldName] = $value;
    });

    return $filteredRows;
  }
}