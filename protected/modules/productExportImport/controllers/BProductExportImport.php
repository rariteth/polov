<?php

namespace argilla\modules\productExportImport\controllers;

use argilla\modules\productExportImport\entity\BExport;
use argilla\modules\productExportImport\entity\BImport;
use argilla\modules\productExportImport\service\ExportService;
use BController;

class BProductExportImport extends BController implements \BackendMenuInterface
{
  public $name = 'Экспорт/импорт';

  protected $exportPath = 'f/csv/export';

  protected $exportFile = 'export';

  public function actionIndex()
  {
    //$this->actionExport();
    $this->redirect('/backend/productExportImport/productExportImport/export');
  }


  public function actionExport()
  {
    $data = [
      'model' => new BExport(),
    ];

    $fullPath = \GlobalConfig::instance()->rootPath.'/'.trim($this->exportPath,'/').'/'.$this->exportFile.'.csv';
    if( file_exists($fullPath) )
    {
      $data['fileLabel'] =  date("H:i:s", filemtime($fullPath));
      $data['urlDownload'] = $this->createUrl('download');
    }

    $this->render('export/index', $data);
  }

  public function actionExportRun()
  {
    $exportModel = new BExport();
    $productIdList = $exportModel->getRelatedProductIdList();

    if( file_exists(\GlobalConfig::instance()->rootPath.'/'.$this->exportPath))
      \CFileHelper::createDirectory($this->exportPath, 0776, true);

    $export = new ExportService();
    $export->setFile($this->exportFile);
    $export->setPath($this->exportPath);

    if( !is_null($productIdList) )
    {
      $criteria = new \CDbCriteria();
      $criteria->addInCondition('id', $productIdList);
      $export->setExportCriteria($criteria);
    }

    $export->export();

    $this->redirect('/backend/productExportImport/productExportImport/export');
  }


  public function actionImport()
  {
    $data = [
      'model' => new BImport(),
    ];

    $this->render('import/index', $data);
  }

  public function actionDownload()
  {
    $file = \GlobalConfig::instance()->rootPath.'/'.trim($this->exportPath,'/').'/'.$this->exportFile.'.csv';

    if( !file_exists($file) )
    {
      \Yii::app()->user->setFlash('error', 'Файл для не создан.');
      exit;
    }

    // сбрасываем буфер вывода PHP, чтобы избежать переполнения памяти выделенной под скрипт
    // если этого не сделать файл будет читаться в память полностью!
    if( ob_get_level() )
    {
      ob_end_clean();
    }

    $fileDate = date( "Ydm_His", filemtime($file) );
    $fileNameArray = explode('.', basename($file));
    $fileName = $fileNameArray[0].$fileDate.'.'.$fileNameArray[1];
    // заставляем браузер показать окно сохранения файла
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename='.$fileName);
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: '.filesize($file));
    // читаем файл и отправляем его пользователю
    readfile($file);
    exit;
  }

  public function initMenu()
  {
    \Yii::app()->menu->getMenuBuilder()->addThirdLevelElement('content', 'product', [
      'id' => 'productExportImport',
      'label' => $this->name,
      'url' => '/backend/productExportImport/productExportImport/export',
      'active' => false,
      'position' => 1000,
      //'icon' => ' fa-credit-card'
    ]);
  }


}