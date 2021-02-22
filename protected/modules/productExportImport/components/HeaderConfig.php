<?php

namespace argilla\modules\productExportImport\components;

use argilla\modules\productExportImport\entity\HeaderItem;

class HeaderConfig
{
  protected $columnConfig;

  protected $headerItems;

  protected $gropedByTable;

  public function __construct(ColumnConfig $columnConfig, $csvHeader)
  {
    $this->columnConfig = $columnConfig;
    $this->configure($csvHeader);
  }

  public function getColumnIndexListByTable($table)
  {
    return $this->gropedByTable[$table];
  }

  public function getHeaderItem($columnIndex): HeaderItem
  {
    return $this->headerItems[$columnIndex];
  }

  protected function configure($csvHeader)
  {
    $columns = $this->columnConfig->getFullHeaderItems();
    foreach($csvHeader as $columnIndex => $item)
    {
      $index = array_search($item, $columns);

      if( $index===false )
        $index = $this->processNewHeaderItem($item);

      if( $index!==false )
      {
        $this->headerItems[$columnIndex] = $columns[$index];
        $this->headerItems[$columnIndex]->initHeader($columnIndex, $item);
      }

      $this->gropedByTable[$this->headerItems[$columnIndex]->getTable()][$columnIndex] = $columnIndex;
    }
  }

  protected function processNewHeaderItem($item)
  {
    return false;
    //return new HeaderItem($item, 'parameter', $item);
  }
}