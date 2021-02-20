<?php

namespace argilla\modules\productExportImport\components\data;

use argilla\modules\productExportImport\repositories\ImportRepository;

class SectionHandler
{
  protected $repository;

  public function __construct(ImportRepository $repository)
  {
    $this->repository = $repository;
  }

  public function start()
  {

  }

  public function handle(Row $row)
  {
    foreach($row->getCells() as $columnIndex => $cell)
    {
      $cell->setFormattedValue($cell->getValueRaw());
/*      $config = $this->getHeaderConfig($columnIndex);
      $this->format($cell, $config);
      $this->validate($cell, $config);*/
    }
  }

/*  protected function validate(Cell $cell, HeaderItem $config)
  {
    foreach($config->getValidatorsList() as $item)
    {
      $item->validate($cell);
    }
  }

  protected function format(Cell $cell, HeaderItem $config)
  {
    $cell->setFormattedValue($cell->getValueRaw());
    foreach($config->getValidatorsList() as $item)
    {
      $item->fromate($cell);
    }
  }*/

  public function flush(RowsList $dataList)
  {
    $this->repository->saveList($dataList);
  }

  public function end()
  {
    // TODO: Implement end() method.
  }
}