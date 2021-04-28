<?php

namespace argilla\modules\productExportImport\controllers;

use argilla\modules\productExportImport\entity\BExport;
use argilla\modules\productExportImport\entity\BImport;
use argilla\modules\productExportImport\service\ExportService;
use BController;
use GlobalConfig;

class BProductConfigController extends BController
{
  public function actionConfig()
  {
    $configName = 'product_export_import_module';
    $configPath = GlobalConfig::instance()->rootPath.'/protected/config/'.$configName.'.json';
    $import = \Yii::app()->request->getParam('import');
    file_put_contents($configPath, json_encode(['import' => $import]));
  }
}