<?php

namespace argilla\modules\productExportImport\repositories;

use argilla\modules\productExportImport\components\data\RowsList;

interface ImportRepository
{
  public function saveList(RowsList $rowsList);
}