<?php

namespace argilla\modules\productExportImport\controllers;

use argilla\modules\productExportImport\entity\BExport;
use argilla\modules\productExportImport\entity\BExportField;
use argilla\modules\productExportImport\service\ExportService;
use argilla\modules\productExportImport\service\ExportGSheetsService;
use Yii;

class BProductExportController extends AbstractProductExportImportController
{
  protected $exportPath = 'f/csv/export';

  protected $exportFile = 'export.csv';

  public function actionIndex()
  {
    //$this->actionExport();
    $this->redirect('/backend/productExportImport/productExport/export');
  }

  public function actionExport()
  {
    $data = [
      'model' => new BExport(),
      'modelF' => new BExportField(),
    ];

    $fullPath = \GlobalConfig::instance()->rootPath.'/'.trim($this->exportPath,'/').'/'.$this->exportFile;
    if( file_exists($fullPath) )
    {
      $data['fileLabel'] =  date("H:i:s", filemtime($fullPath));
      $data['urlDownload'] = $this->createUrl('download');
    }

    $this->render('export/index', $data);
  }

    
  public function actionExportRun()
  {
    echo '<pre>'; 
    extract($_GET);
    $only_products=((bool)$only_products)??false;  
    $only_sections=((bool)$only_sections)??false; 
    $gsheet=((bool)$gsheet)??false;  
      
    if($only_sections) $only_products=true;

    $exportModel = new BExport();
    $productIdList = $exportModel->getRelatedProductIdList();
      
    $exportFieldModel = new BExportField();
    $fieldList = $exportFieldModel->getFieldMameList($only_sections?['section_id'=>'section_id']:[]);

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
      
    $export->setColumnConfigVar('only_products',$only_products); 
    $export->setColumnConfigVar('only_sections',$only_sections); 
    $export->setExportFields($fieldList);
    $export->export();
      
    if($gsheet){
        $file = \GlobalConfig::instance()->rootPath.'/'.trim($this->exportPath,'/').'/'.$this->exportFile;

        if(file_exists($file)){
            $exportGoogle = new ExportGSheetsService();
            $exportGoogle->setFile($this->exportFile);
            $exportGoogle->setPath($this->exportPath);
            $exportGoogle->export();
        }
    }

    $this->redirect('/backend/productExportImport/productExport/export');
  }
    

  public function actionDownload()
  {
    $file = \GlobalConfig::instance()->rootPath.'/'.trim($this->exportPath,'/').'/'.$this->exportFile;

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
}