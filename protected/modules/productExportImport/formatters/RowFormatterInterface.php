<?php

namespace argilla\modules\productExportImport\formatters;

use argilla\modules\productExportImport\entity\Row;

interface RowFormatterInterface
{
  public function formatRow(Row $row);
}