<?php

namespace argilla\modules\productExportImport\formatters;

use argilla\modules\productExportImport\components\data\Row;
use argilla\modules\productExportImport\components\StructureTreeManager;

class AssignmentRowFormatter implements RowFormatterInterface
{
  protected $structureManager;

  public function __construct()
  {
    $this->structureManager = StructureTreeManager::getInstance();
  }

  public function formatRow(Row $row)
  {
    $data = $row->getRowList()->getFilteredRow($row, 'product_assignment');
    $this->structureManager->formatCellArray($data);
  }

}