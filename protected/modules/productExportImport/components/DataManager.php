<?php

namespace argilla\modules\productExportImport\components;

use argilla\modules\productExportImport\components\data\Row;
use argilla\modules\productExportImport\components\data\RowsList;

class DataManager
{
  protected $handlers = [];

  protected $flushSize = 100;

  protected $counter;

  /** @var RowsList */
  protected $rowsList;

  protected $columnConfig;

  public function __construct(ColumnConfig $columnConfig)
  {
    $this->columnConfig = $columnConfig;
  }

  /**
   * @param int $flushSize
   *
   * @return DataManager
   */
  public function setFlushSize(int $flushSize): DataManager
  {
    $this->flushSize = $flushSize;

    return $this;
  }

  public function addHandler($handler)
  {
    $this->handlers[] = $handler;
  }

  public function process($iterator)
  {
    $this->setStart();

    foreach($iterator as $index => $row)
    {
      if( !is_array($row) )
        break;

      if( $index == 0 )
      {
        $this->rowsList->setHeaderConfig(new HeaderConfig($this->columnConfig, $row));
        continue;
      }

      $this->setDataRow($row, $index);
      $this->setFlush();
    }

    $this->setEnd();
  }

  protected function setStart()
  {
    $this->rowsList = new RowsList();

    foreach($this->handlers as $handler)
    {
      $handler->start();
    }
  }

  protected function setDataRow($rowData, $index)
  {
    $row = new Row($index, $this->rowsList);

    foreach($rowData as $columnIndex => $cellValue)
    {
      $row->createCell($cellValue, $columnIndex);
    }

    foreach($this->handlers as $handler)
    {
      $handler->handle($row);
    }
    $this->rowsList->add($row);
  }

  protected function setEnd()
  {
    $this->setFlush(true);
    foreach($this->handlers as $handler)
    {
      $handler->end();
    }
    $this->rowsList->clear();
  }

  protected function setFlush($end = false)
  {
    $this->counter++;
    if( $this->counter == $this->flushSize || $end)
    {
      foreach($this->handlers as $handler)
      {
        $handler->flush($this->rowsList);
      }
      $this->rowsList->clear();
      $this->counter = 0;
      return;
    }
  }
}