<?php

namespace argilla\modules\productExportImport\controllers;

use argilla\core\process\Process;
use argilla\core\process\ProgressProcess;
use argilla\modules\productExportImport\entity\BExport;
use argilla\modules\productExportImport\entity\BImport;
use argilla\modules\productExportImport\entity\BImportImages;
use argilla\modules\productExportImport\service\ExportService;
use argilla\modules\productExportImport\service\ImportService;
use Arr;
use BController;
use CUploadedFile;
use Utils;
use Yii;

class AbstractProductExportImportController extends BController implements \BackendMenuInterface
{
  public $name = 'Экспорт/импорт';

  protected $importFilePath = 'f/csv/import';

  public function initMenu()
  {
    \Yii::app()->menu->getMenuBuilder()->addThirdLevelElement('content', 'product', [
      'id' => 'productExportImport',
      'label' => $this->name,
      'url' => '/backend/productExportImport/productExport/export',
      'active' => false,
      'position' => 1000,
      //'icon' => ' fa-credit-card'
    ]);
  }

  protected function activeMenu()
  {
    if($menuElement = Arr::get(Yii::app()->menu->getMenuBuilder()->getThirdLevel('product'), 'productExportImport'))
    {
      Yii::app()->menu->getMenuBuilder()->menu->tree['content']['items']['product']['active'] = true;
      Yii::app()->menu->getMenuBuilder()->menu->tree['content']['items']['product']['items']['productExportImport']['active'] = true;
    }
  }

  protected function getImportFilePath()
  {
    return \GlobalConfig::instance()->rootPath.'/'.trim($this->importFilePath, '/');
  }

  protected function createDirIfNotExists($dir)
  {
    if(!file_exists($dir))
      \CFileHelper::createDirectory($dir, 0776, true);
  }
}