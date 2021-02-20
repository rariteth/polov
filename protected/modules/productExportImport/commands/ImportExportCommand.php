<?php

namespace argilla\modules\productExportImport\commands;

use argilla\modules\productExportImport\service\ExportService;
use argilla\modules\productExportImport\service\ImportService;
use CConsoleCommand;

class ImportExportCommand extends CConsoleCommand
{
  public $defaultAction = 'import';

  public function actionImport()
  {
    $service = new ImportService();
    $service->import();
  }

  public function actionExport()
  {
    $service = new ExportService();
    $service->export();
  }
}