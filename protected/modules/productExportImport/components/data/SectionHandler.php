<?php

namespace argilla\modules\productExportImport\components\data;

use argilla\modules\productExportImport\entity\Cell;
use argilla\modules\productExportImport\entity\Row;
use argilla\modules\productExportImport\entity\RowsList;
use argilla\modules\productExportImport\formatters\CellFormatterInterface;
use argilla\modules\productExportImport\repositories\RepositoryInterface;

class SectionHandler
{
  protected $repository;

  public function __construct(RepositoryInterface $repository)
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
      $this->formatCell($cell);
      /*$this->validate($cell, $config);*/
    }

     //$this->
  }

/*  protected function validate(Cell $cell, HeaderItem $config)
  {
    foreach($config->getValidatorsList() as $item)
    {
      $item->validate($cell);
    }
  }*/

  protected function formatCell(Cell $cell)
  {
    if(!($formatterList = $cell->getHeaderItem()->getCellFormattersList()))
    {
      $value = trim($cell->getValueRaw());
      if( $relatedField = $cell->getHeaderItem()->getRelatedField($cell->getHeaderItem()->getFieldName()))
      {
        $cell->setFormattedValue($relatedField->getPrimaryKey($value));
      }
      else
      {
        $cell->setFormattedValue($value);
      }
    }

    array_walk($formatterList, function (CellFormatterInterface  $formatter) use($cell) {
      $formatter->formatCell($cell);
    });
  }

  public function flush(RowsList $dataList)
  {
      
    $this->repository->saveList($dataList);
  }

  public function end()
  {
    // TODO: Implement end() method.
  }
}