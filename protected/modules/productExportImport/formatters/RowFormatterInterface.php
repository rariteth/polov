<?php

namespace argilla\modules\productExportImport\formatters;

use argilla\modules\productExportImport\components\data\Row;

interface RowFormatterInterface
{
  public function formatRow(Row $row);
}