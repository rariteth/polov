<?php

namespace argilla\modules\productExportImport\formatters;

use argilla\modules\productExportImport\entity\Cell;

interface CellFormatterInterface
{
  public function formatCell(Cell $cell);
}