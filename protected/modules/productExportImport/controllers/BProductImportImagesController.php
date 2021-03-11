<?php

namespace argilla\modules\productExportImport\controllers;

use argilla\core\process\Process;
use argilla\modules\productExportImport\entity\BImportImages;
use argilla\modules\productExportImport\service\ImportImagesService;
use CUploadedFile;
use Utils;
use Yii;

class BProductImportImagesController extends AbstractProductExportImportController
{
  protected $importFilePath = 'f/import-images/upload';

  protected $fileName = 'files.zip';

  public function actionImport()
  {
    $this->activeMenu();

    $importModel = new BImportImages();
    $data = [
      'model' => $importModel,
      'fileUploaded' => file_exists($this->getImportFilePath().'/'.$this->fileName)
    ];

    $this->render('importImages/index', $data);
  }

  public function actionUpload()
  {
    $importModel = new BImportImages();

    if( Yii::app()->request->isPostRequest )
    {
      if( $file = CUploadedFile::getInstance($importModel, "file") )
      {
        $fullPath = $this->getImportFilePath();
        $this->createDirIfNotExists($fullPath);
        $file->saveAs($fullPath.'/'.$this->fileName);
      }
    }

    $this->redirect('/backend/productExportImport/productImportImages/import');
  }

  public function actionImportRun()
  {
    $this->activeMenu();

    $processName = 'import_product_images';
    $processProgressName = 'import_images_progress';
    if( file_exists($this->getImportFilePath().'/'.$this->fileName) )
    {
      $process = new Process($processName);
      //if( !$process->isRunning() )
      {
        Yii::app()->eventManager->makeAfterEnd(function () use ($process) {
          Utils::longLife(30);
          Utils::finishRequest();
          $path = '/f/import-images/upload/';
          $workPath = '/f/import-images/import/';
          $process->start('Импорт изображений запущен, может занять несколько минт');
          $this->createDirIfNotExists(\GlobalConfig::instance()->rootPath.$path);
          $this->createDirIfNotExists(\GlobalConfig::instance()->rootPath.$workPath);

          $importService = new ImportImagesService();
          $importService->setFile($this->fileName);
          $importService->setPath($path);
          $importService->setWorkPath($workPath);
          $importService->import($process);

          unlink($this->getImportFilePath().'/'.$this->fileName);

          $process->finish('Импорт завершен');
        });
      }
    }
    else
    {
      $this->redirect('/backend/productExportImport/productImportImages/import');
    }

    $this->render('importImages/progress', [
      'processName' => $processName,
      //'processProgressName' => $processProgressName
    ]);
  }
}