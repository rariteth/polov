<?php

namespace argilla\modules\productExportImport\components;

use argilla\modules\productExportImport\entity\HeaderItem;
use RuntimeException;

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
    $this->validate($csvHeader);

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

  protected function validate($csvHeader)
  {
    $usedFields = [];

    array_walk($csvHeader, function ($label) use (&$usedFields) {
      $label = trim($label);
      $usedFields[$label] = !isset($usedFields[$label]) ? 1 : $usedFields[$label] + 1;
    });

    $notUnique = array_filter($usedFields, function ($value){
      return $value > 1;
    });

    if( $notUnique )
      throw new RuntimeException('Ошибка работы импорта, файл содержет не уникальные поля: '.implode(', ', array_keys($notUnique)));
  }
}