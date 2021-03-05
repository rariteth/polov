<?php

namespace argilla\modules\productExportImport\controllers;

use argilla\core\process\Process;
use argilla\core\process\ProgressProcess;
use argilla\modules\productExportImport\entity\BExport;
use argilla\modules\productExportImport\entity\BImport;
use argilla\modules\productExportImport\service\ExportService;
use argilla\modules\productExportImport\service\ImportService;
use Arr;
use BController;
use CUploadedFile;
use Utils;
use Yii;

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

    $path = \GlobalConfig::instance()->rootPath.'/'.$this->exportPath;
    $this->createDirIfNotExists($path);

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
    $this->activeMenu();

    $importModel = new BImport();
    $data = [
      'model' => $importModel,
      'fileUploaded' => file_exists($this->getImportFilePath().'/import.csv')
    ];

    $this->render('import/index', $data);
  }

  public function actionUpload()
  {
    $importModel = new BImport();

    if(Yii::app()->request->isPostRequest)
    {
      if( $file = CUploadedFile::getInstance($importModel, "file") )
      {
        $fullPath = $this->getImportFilePath();
        $this->createDirIfNotExists($fullPath);
        $file->saveAs($fullPath.'/import.csv');
      }
    }

    $this->redirect('/backend/productExportImport/productExportImport/import');
  }

  public function actionImportRun()
  {
    $this->activeMenu();

    $processName = 'import_product_form_csv';
    $processProgressName = 'import_from_csv_progress';

    if(file_exists($this->getImportFilePath().'/import.csv'))
    {
      $process = new Process($processName);
      if(!$process->isRunning())
      {
        Yii::app()->eventManager->makeAfterEnd(function () use ($process) {
          Yii::import('frontend.share.currency.CurrencyManager');
          Utils::longLife(30);
          Utils::finishRequest();
          $path = '/f/csv/backup/'.date('YmdHis');
          $process->start('Импорт запущен, может занять несколько минт');
          $this->createDirIfNotExists(\GlobalConfig::instance()->rootPath.$path);
          $exportService = new ExportService();
          $exportService->setFile('export_backup');
          $exportService->setPath($path);
          $exportService->export();

          $importService = new ImportService();
          $importService->setPath('f/csv/import');
          $importService->setFile('import');
          $importService->importWithDependency($process);

          rename($this->getImportFilePath().'/import.csv', \GlobalConfig::instance()->rootPath.$path.'/import.csv');

          $process->finish('Импорт завершен');
        });
      }
    }
    else
    {
      $this->redirect('/backend/productExportImport/productExportImport/import');
    }

    $this->render('import/progress', [
      'processName' => $processName,
      'processProgressName' => $processProgressName
    ]);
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
    $path = 'f/csv/import';
    return \GlobalConfig::instance()->rootPath.'/'.$path;
  }

  protected function createDirIfNotExists($dir)
  {
    if(!file_exists($dir))
      \CFileHelper::createDirectory($dir, 0776, true);
  }
}