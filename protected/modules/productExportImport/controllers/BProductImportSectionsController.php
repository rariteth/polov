<?php

namespace argilla\modules\productExportImport\controllers;

use argilla\core\process\Process;
use argilla\modules\productExportImport\entity\BImport;
use argilla\modules\productExportImport\service\ExportService;
use argilla\modules\productExportImport\service\ImportService;
use CUploadedFile;
use ImportHelper;
use Utils;
use Yii;

class BProductImportSectionsController extends BProductImportController
{
  public function actionImport()
  {
    $this->activeMenu();

    $importModel = new BImport();
    $data = [
      'model' => $importModel,
      'fileUploaded' => file_exists($this->getImportFilePath().'/import.csv')
    ];

    $this->render('importSections/index', $data);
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

    $this->redirect('/backend/productExportImport/productImportSections/import');
  }

    
    
  public function actionImportRun()
  {
    $this->activeMenu();
      
    $processName = 'import_sections_from_csv';
    $processProgressName = 'import_sections_from_csv_progress';
      
    unlink(\GlobalConfig::instance()->rootPath.'/protected/runtime/process/'.$processName.'.process');
    unlink(\GlobalConfig::instance()->rootPath.'/protected/runtime/process/'.$processProgressName.'.process');

    if(file_exists($this->getImportFilePath().'/import.csv'))
    {
      $process = new Process($processName);
      if(!$process->isRunning())
      {
        Yii::app()->eventManager->makeAfterEnd(function () use ($process) {
          Utils::longLife(30);
          Utils::finishRequest();
          $path = '/f/csv/backup/'.date('YmdHis');
          $fullPath = \GlobalConfig::instance()->rootPath.$path;
          $process->start('Импорт запущен, может занять несколько минут');
          $this->createDirIfNotExists($fullPath);
          $exportService = new ExportService();
          $exportService->setFile('export_backup.csv');
          $exportService->setPath($path);
          $exportService->export();
            
          $importService = new ImportService();
          $importService->setPath('f/csv/import');
          $importService->setFile('import.csv');
          $importService->runImportSections($process);
            
          $process->finish('Импорт завершен');
            
          rename($this->getImportFilePath().'/import.csv', $fullPath.'/import.csv');
            
          $success = ImportHelper::zip($fullPath.'.zip', $fullPath.'/*');
          if($success)
            ImportHelper::removeDir($fullPath);
            
        });
      }
    }
    else
    {
      $this->redirect('/backend/productExportImport/productImportSections/import');
    }

    $this->render('importSections/progress', [
      'processName' => $processName,
      'processProgressName' => $processProgressName
    ]);
  }
}