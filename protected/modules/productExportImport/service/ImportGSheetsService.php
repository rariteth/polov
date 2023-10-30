<?php

namespace argilla\modules\productExportImport\service;

use argilla\modules\productExportImport\service\GoogleService;
use argilla\core\logger\ILogger;
use argilla\core\logger\Logger;
use argilla\core\csv\CsvBuilder;
use argilla\core\process\Process;
use argilla\modules\productExportImport\components\data\ProgressHandler;


class ImportGSheetsService extends ImportService
{
  public function download($gsheet,Process $process = null)
  {
    $logger = new Logger('import_from_csv.log');
  
    //получение данных и формирование файла импорта
    $columnCount=0;  
    $rowCount=$gsheet->getProperties()->getGridProperties()->rowCount; 
      
    $csvBuilder = new CsvBuilder($this->getCsvConfig());
    $csvBuilder->setFilePermission(0777);
    $csvBuilder->create();
      
    $connect=$service = new GoogleService();
     
    $step=500;
    $progress=new ProgressHandler(ceil($rowCount/$step),'download_from_google_progress'); 
      
    $progress->start();
    
    $logger->log('Начало получения данных');
    $logger->flush();
 
    for($i=0;$i<$rowCount;$i=$i+$step){
        $limitLoop=10; 
        
        Loop:
        
        try{
            //данные
            $response = $connect->service->spreadsheets_values->get($connect->getId(), $gsheet->getProperties()->title.'!'.($i+1).':'.($i+$step));

            $data=$response->values;
            
            //var_dump($data);
            if(!$data) break;
            
        } catch (\Google_Exception | \Google_Service_Exception $e) {

            $reason = $e->getErrors()[0]['reason'];

            // При превышении лимита на количество запросок к API ставим паузу и, используя оператор goto запускаем процесс по новой
            if ($reason == 'rateLimitExceeded') {
                
                $logger->log('Отказ в соединении - превышение лимита запросов');
                $logger->flush();
                
                if($limitLoop>=0) {
                    $limitLoop--;
                    $logger->log('Пауза и попытка возобновления ('.$limitLoop.')');
                    $logger->flush();
                    sleep(10);
                    goto Loop;
                }
            }                 
            $this->redirect($this->createUrl('import').'?errorMessage='.urlencode('Ошибка получения выгрузки '.(int)$_GET['gid'].' с сервера Google.'));
        } 
        
        $csvBuilder->writePartData($data);
        
        $progress->increaseProgress();
    } 
      
    $logger->log('Конец получения данных');
    $logger->flush();
      
    $progress->end(); 
      
  }
    
}