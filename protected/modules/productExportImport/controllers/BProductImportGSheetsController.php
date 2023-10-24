<?php

namespace argilla\modules\productExportImport\controllers;

use argilla\core\process\Process;
use argilla\modules\productExportImport\service\GoogleService;
use argilla\modules\productExportImport\service\ImportGSheetsService;
use argilla\core\logger\ILogger;
use argilla\core\logger\Logger;
use Utils;
use Yii;


class BProductImportGSheetsController extends BProductImportController
{
    
  public function actionImport()
  {
    $this->activeMenu();
      
    $data = [
      'model' => $this->connectToGSheets()
    ];

    $this->render('importGSheets/index', $data);
  }
    
    
  public function actionImportRun()
  {
      
    $connect=$this->connectToGSheets(); 
      
    $gsheet=null;  
      
    foreach($connect->service->spreadsheets->get($connect->getId())->getSheets() as $sheet) {
        
        if($sheet->getProperties()->sheetId==(int)$_GET['gid']) {
           
           $gsheet=$sheet;
           break;
        }
    }
  
    if(!$gsheet) die($this->redirect($this->createUrl('import').'?errorMessage='.urlencode('Выгрузка '.(int)$_GET['gid'].' не найдена')));
      
    $this->activeMenu();
      
    $processName = 'download_from_google';
    $processProgressName = 'download_from_google_progress';
      
    unlink(\GlobalConfig::instance()->rootPath.'/protected/runtime/process/'.$processName.'.process');
    unlink(\GlobalConfig::instance()->rootPath.'/protected/runtime/process/'.$processProgressName.'.process');

    $process = new Process($processName);
      
      if(!$process->isRunning())
      {
        Yii::app()->eventManager->makeAfterEnd(function () use ($gsheet,$process) {
          Utils::longLife(30);
          Utils::finishRequest();
          $process->start('Процесс получения данных запущен, может занять несколько минут');
          $fullPath = $this->getImportFilePath();
          $this->createDirIfNotExists($fullPath);
            
          $importService = new ImportGSheetsService();
          $importService->setPath('f/csv/import');
          $importService->setFile('import.csv');
          $typeImport=$importService->download($gsheet,$process);
          $process->finish('Процесс получения данных завершен');
        });
          
        //определение типа экспорта
        $typeImport='productImport'; 
        $response = $connect->service->spreadsheets_values->get($connect->getId(), $gsheet->getProperties()->title.'!A1:B2');
        $data=$response->values;
          
        if(count($data[0])==2 && $data[0][1]=='Раздел' && (is_numeric($data[1][1]) || strpos($data[1][1],',')!==false))  $typeImport='productImportSections';
          
        //перенаправление на соотв импорт   
        $this->redirect('/backend/productExportImport/'.$typeImport.'/ImportRun');
    }
    else
    {
      $this->redirect($this->createUrl('import'));
    }

    $this->render('importGSheets/progress', [
      'processName' => $processName,
      'processProgressName' => $processProgressName
    ]);

  }
    
    
  public function actionImportAdditionalInfo()
  {
    //echo json_encode($_GET); 
      
    $connect=$this->connectToGSheets(); 
      
    foreach($connect->service->spreadsheets->get($connect->getId())->getSheets() as $sheet) {
        
        if($sheet->getProperties()->sheetId==(int)$_GET['gid']) {
            
            $gid=(int)$_GET['gid'];
            $columnCount=null; 
            $headers=null;
            $type=null;
            $products=0;
            $offers=0;
            $info=[];
            
            $rowCount=$sheet->getProperties()->getGridProperties()->rowCount; 
            $step=500;
            for($i=0;$i<$rowCount;$i=$i+$step){
                $limitLoop=10; 

                Loop:

                try{
                    //данные
                    $response = $connect->service->spreadsheets_values->get($connect->getId(), $sheet->getProperties()->title.'!'.($i+1).':'.($i+$step));
                    $data=$response->values;
                    //var_dump($data);
                    if(!$data) break;

                    if(!$headers) $headers=$data[0];

                    if(!$columnCount) $columnCount=count($headers);

                    //type
                    if(!$type) {
                        $type='common';
                        if($columnCount==2 && $headers[1]=='Раздел' && (is_numeric($data[1][1]) || strpos($data[1][1],',')!==false)) $type='sections';
                    }


                    foreach($data as $row){
                        
                        if(empty($row)) continue;

                        if($type=='common') {

                            if(is_numeric($row[1]) && !empty($row[1])) $offers++; else $products++;                    
                        }
                        else {

                          $products++;  
                        }
                    }

                } catch (\Google_Exception | \Google_Service_Exception $e) {

                    $reason = $e->getErrors()[0]['reason'];

                    // При превышении лимита на количество запросок к API ставим паузу и, используя оператор goto запускаем процесс по новой
                    if ($reason == 'rateLimitExceeded') {

                        if($limitLoop>=0) {
                            $limitLoop--;
                            sleep(10);
                            goto Loop;
                        }
                    }                 
                } 
            }  
            
            
           break;
        }
    }
      $products--;
      $countRow=$products+$offers;
      echo json_encode(compact('gid','headers','type','products','offers','countRow')); 
  }
    
   
  public function actionImportDelete()
  {
    $logger = new Logger('import_from_csv.log');
      
    $connect=$this->connectToGSheets(); 
      
    $requests=[
         new \Google_Service_Sheets_Request([
        'deleteSheet' => [
            'sheetId' => (int)$_GET['gid'],
         ]
      ])
    ];
      
    try{
        $connect->setRequestUpdate($requests); 
    } catch (\Google_Exception | \Google_Service_Exception $e) {
        $logger->log('Ошибка операции Google');
        $logger->log('Google_Exception: '.$e->getErrors()[0]['message'].': '.$e->getLine());
        $logger->flush();
        
        $this->redirect($this->createUrl('import').'?errorMessage='.urlencode('Ошибка удаления выгрузки '.(int)$_GET['gid'].': '.$e->getErrors()[0]['message']));
    } 
      
    $this->redirect($this->createUrl('import').'?successMessage='.urlencode('Успешно'));
  }
    
  private function connectToGSheets(){
      
    $logger = new Logger('import_from_csv.log');
      
    try{
        return $service = new GoogleService(); 
        
    } catch (\Google_Exception | \Google_Service_Exception $e) {

        $logger->log('Ошибка при подключении к сервисам Google');
        $logger->log('Google_Exception: '.$e->getErrors()[0]['message'].': '.$e->getLine());
        $logger->flush();
    } 
      
  }  
    
}