<?php

namespace argilla\modules\productExportImport\repositories;

use argilla\modules\productExportImport\entity\RowsList;

interface RepositoryInterface
{
  public function saveList(RowsList $rowsList);
}