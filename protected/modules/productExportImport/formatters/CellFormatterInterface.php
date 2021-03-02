<?php

namespace argilla\modules\productExportImport\formatters;

use argilla\modules\productExportImport\components\data\Cell;

interface CellFormatterInterface
{
  public function formatCell(Cell $cell);
}