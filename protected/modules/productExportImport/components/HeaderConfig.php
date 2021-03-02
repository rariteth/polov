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

  /**
   * @return ColumnConfig
   */
  public function getColumnConfig(): ColumnConfig
  {
    return $this->columnConfig;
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

    array_walk($csvHeader, function ($headerLabel, $columnIndex) use($columns) {
      if(array_search($headerLabel, $columns)!==false)
        return;

      $this->columnConfig->addNewParameterHeaderItem($headerLabel);
    });

    $columns = $this->columnConfig->getFullHeaderItems();

    foreach($csvHeader as $columnIndex => $item)
    {
      $index = array_search($item, $columns);

      if( $index!==false )
      {
        $this->headerItems[$columnIndex] = $columns[$index];
        $this->headerItems[$columnIndex]->initHeader($columnIndex, $item);
      }

      $this->gropedByTable[$this->headerItems[$columnIndex]->getTable()][$columnIndex] = $columnIndex;
    }
  }
}