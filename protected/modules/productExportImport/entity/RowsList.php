<?php

namespace argilla\modules\productExportImport\entity;

use argilla\modules\productExportImport\components\HeaderConfig;
use League\Event\AbstractListener;
use League\Event\Emitter;

class RowsList extends Emitter
{
  const EVENT_CLEAR = 'clear';

  protected $rows;

  /** @var HeaderConfig */
  protected $headerConfig;

  /** @var Stats */
  protected $stats;

  public function __construct()
  {
    $this->stats = new Stats();
  }

  public function setHeaderConfig($headerConfig)
  {
    $this->headerConfig = $headerConfig;
    $events = $this->headerConfig->getColumnConfig()->getEvens();
    array_walk($events, function ($listenersClassList, $eventName) {
      $this->addListener($eventName, function ($sender) use($listenersClassList) {
        $args = func_get_args();
        array_walk($listenersClassList, function ($listenerClass) use($args) {
            /** @var AbstractListener $instance */
          $instance = new $listenerClass;
          call_user_func_array([$instance, "handle"], $args);
        });
      });
    });
  }

  public function getHeaderConfig(): ?HeaderConfig
  {
    return  $this->headerConfig;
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
    return array_filter($this->rows, function (Row $row) {
      return !$row->hasErrors();
    });
  }

  public function getFilteredRowsList($table, $mergeWithColumnIndexList = [])
  {
    $list = $this->getRows();
    return array_map(function (Row $row) use($table, $mergeWithColumnIndexList) {
      return $this->getFilteredRow($row, $table, $mergeWithColumnIndexList);
    }, $list);
  }

  /**
   * @param Row $row
   * @param $table
   * @param array $mergeWithColumnIndexList
   *
   * @return Cell[]
   */
  public function getFilteredRow(Row $row, $table, $mergeWithColumnIndexList = [])
  {
    $columnIndexList = array_merge($mergeWithColumnIndexList, $this->headerConfig->getColumnIndexListByTable($table));
    $filteredRows = [];

    $newCounter = 1;
    array_walk($columnIndexList, function ($columnIndex) use(&$filteredRows, $row, &$newCounter) {
      $fieldName = $this->headerConfig->getHeaderItem($columnIndex)->getFieldName();
      if( is_null($fieldName) )
        $fieldName = 'new'.$newCounter++;

      $value = $row->getCellByColumnIndex($columnIndex);
      if( !is_null($value) )
        $filteredRows[$fieldName] = $value;
    });

    return $filteredRows;
  }

  /**
   * @return Stats
   */
  public function getStats()
  {
    return $this->stats;
  }
}