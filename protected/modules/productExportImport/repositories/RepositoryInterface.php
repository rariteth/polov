<?php

namespace argilla\modules\productExportImport\repositories;

use argilla\modules\productExportImport\components\data\RowsList;

interface RepositoryInterface
{
  public function saveList(RowsList $rowsList);
}