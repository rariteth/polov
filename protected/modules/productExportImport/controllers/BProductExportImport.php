<?php

namespace argilla\modules\productExportImport\controllers;

use argilla\modules\productExportImport\ProductExportImportService;
use BController;

class BProductExportImport extends BController
{
  public $name = 'Экспорт/импорт';

  protected $service;

  public function __construct($id, $module = null)
  {
    parent::__construct($id, $module);

    $this->service = new ProductExportImportService();
  }

  public function actionExport()
  {
    $this->service->export();
  }
}