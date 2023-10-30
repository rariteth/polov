<?php

namespace argilla\modules\productExportImport\service;

use argilla\core\csv\CsvStreamIterator;
use argilla\core\buffer\Buffer;
use argilla\core\logger\ILogger;
use argilla\core\logger\Logger;
use argilla\modules\productExportImport\service\GoogleService;
use Arr;

class ExportGSheetsService extends ExportService
{
  private $sheets;
    
  private $currentIndex;
    
  private $service;
    
  private $logger;
    
  public function __construct()
  {
    parent::__construct();
      
    $this->logger = new Logger('export_to_csv.log');
      
    try{
        $this->service = new GoogleService(); 
        
    } catch (\Google_Exception | \Google_Service_Exception $e) {

        $this->logger->log('Ошибка при подключении к сервисам Google');
        $this->logger->log('Google_Exception: '.$e->getErrors()[0]['message'].': '.$e->getLine());
        $this->logger->flush();
    } 
  }


  public function export()
  {
    $this->logger->log('Старт экспорта в Google Таблицы');
    $this->logger->flush();
      
    $csvConfig=$this->getCsvConfig();
      
    $file = $csvConfig->getFilePath();
      
    if(!file_exists($file)){
        
        $this->logger->log('Не найден файл-источник экспорта в Google');
        $this->logger->flush();
        return;
    }
      
    $fileDate = date( "Ydm_His", filemtime($file) );
    $fileNameArray = explode('.', basename($file));
    $fileName = basename($fileNameArray[0].$fileDate.'.'.$fileNameArray[1],'.csv');
      
    $this->currentIndex=$fileName;
    
    try{
        
       $this->sheets=$this->service->getSheets();  

    } catch (\Google_Exception | \Google_Service_Exception $e) {

        $this->logger->log('Ошибка запроса в Google');
        $this->logger->log('Google_Exception: '.$e->getErrors()[0]['message'].': '.$e->getLine());
        $this->logger->flush();
    } 
      
    //если листа такого нет -добавляем
    if(empty($this->sheets[$fileName])) {
                
        $requests = [
          new \Google_Service_Sheets_Request([
              'addSheet' => [
                  'properties' => [
                      'title' => $fileName
                    ],
                 ]
             ])
          ];
        
        $response = $this->updateSpreadsheetRequest($requests);
        
        $this->sheets[$response['replies'][0]['addSheet']["properties"]["title"]]=$response['replies'][0]['addSheet']["properties"]["sheetId"];
    }
     
    $iterator = new CsvStreamIterator($csvConfig);
  
    $this->write($iterator);
      
    $this->logger->log('Конец экспорта в Google Таблицы');
    $this->logger->flush();
  }

  protected function write($iterator)
  {
    
    array_walk($this->sheets,function($sheetId,$sheetName) use($iterator) {
        
        if($sheetName!=$this->currentIndex) return;
        
        $i=0;
        $data=[];
        
        $rowDataBuffer = new Buffer(1000); //на 1000 строк
        
        $rowDataBuffer->setOnFullEventHandler(function ($data) use ($sheetName){
            $limitLoop=10;
            Loop:
            
            $this->logger->log('Экспортирование '.count($data).' строк...');
            $this->logger->flush();
            
            try{
                //данные
                $this->service->appendValues($data,$sheetName.'!'.'A1');
                
            } catch (\Google_Exception | \Google_Service_Exception $e) {

                $reason = $e->getErrors()[0]['reason'];
 
                // При превышении лимита на количество запросок к API ставим паузу и, используя оператор goto запускаем процесс по новой
                if ($reason == 'rateLimitExceeded') {
                    
                    $this->logger->log('Отказ в соединении - превышение лимита запросов');
                    $this->logger->flush();

                    if($limitLoop>=0) {
                        $limitLoop--;
                        $this->logger->log('Пауза и попытка возобновления ('.$limitLoop.')');
                        $this->logger->flush();
                        sleep(10);
                        goto Loop;
                    }
                }                 
                
                $this->logger->log('Ошибка запроса в Google');
                $this->logger->log('Google_Exception: '.$e->getErrors()[0]['message'].': '.$e->getLine());
                $this->logger->flush();
            } 
            
            $this->logger->log('Успешно.');
            $this->logger->flush();
            
        });
        
        foreach($iterator as $item) {
            
            $i++;
            
            if(empty($item)) continue;
            
            //заголовки
            if($i==1){
                
                try{
                    $this->service->appendValues([$item],$sheetName.'!'.'A1');
                    
                } catch (\Google_Exception | \Google_Service_Exception $e) {

                    $this->logger->log('Ошибка запроса в Google');
                    $this->logger->log('Google_Exception: '.$e->getErrors()[0]['message'].': '.$e->getLine());
                    $this->logger->flush();
                } 
                
                $requests=[
                  /*new \Google_Service_Sheets_Request([
                      'updateCells' => [//очистка таблицы
                          'range' => [
                              'sheetId' => $sheetId
                        ],
                        'fields' => 'userEnteredValue'
                      ]
                   ]),*/
                     new \Google_Service_Sheets_Request([
                    'repeatCell' => [
                        'cell' => [
                            'userEnteredFormat' => [
                                'backgroundColor' => [
                                    'red' => 68/255,
                                    'green' => 148/255,
                                    'blue' => 201/255
                                ],
                                'horizontalAlignment'=>'CENTER',
                                'verticalAlignment'=>'MIDDLE',
                                //'wrapStrategy'=>'WRAP',
                                'padding'=>[
                                    'left'=>10,
                                    'right'=>10,
                                ],
                                'textFormat'=>[
                                    'foregroundColor'=>[
                                        "red"=> 1,
                                        "green"=> 1,
                                        "blue"=> 1
                                    ],
                                    'fontSize'=>10,
                                    'bold'=>true
                                ]
                            ]
                        ],
                        'range' => [
                            'sheetId' => $sheetId,  
                            'startRowIndex' => 0,
                            'endRowIndex' => 1,
                        ],
                        'fields' => 'userEnteredFormat(backgroundColor,textFormat,horizontalAlignment,verticalAlignment,wrapStrategy,padding)'
                     ]
                  ]),
                     new \Google_Service_Sheets_Request([
                    'autoResizeDimensions' => [
                        'dimensions' => [
                            'sheetId' => $sheetId,
                            'dimension'=>'COLUMNS',
                            'startIndex'=> 0,
                            'endIndex'=> count($item),
                        ]
                     ]
                  ]),             
                     new \Google_Service_Sheets_Request([
                    'updateSheetProperties' => [
                        'properties' => [
                            'sheetId' => $sheetId,
                            'gridProperties'=>[
                                'frozenRowCount'=>1
                            ]
                        ],
                        'fields'=>'gridProperties(frozenRowCount)'
                     ]
                  ])
                ];         

                $this->updateSpreadsheetRequest($requests);
                
                continue;
            }
            
            $rowDataBuffer->add($item);
        }
        
        $rowDataBuffer->raiseEventOnFull();
        
        $requests=[
             new \Google_Service_Sheets_Request([
            'autoResizeDimensions' => [
                'dimensions' => [
                    'sheetId' => $sheetId,
                    'dimension'=>'COLUMNS',
                    'startIndex'=> 0,
                    'endIndex'=> 1 ,
                ]
             ]
          ])
        ];
        
        
        $this->updateSpreadsheetRequest($requests);        
    });
  }
   
    
  private function updateSpreadsheetRequest($requests){
     
    try{
       return $this->service->setRequestUpdate($requests); 
        
    } catch (\Google_Exception | \Google_Service_Exception $e) {

        $this->logger->log('Ошибка запроса в Google');
        $this->logger->log('Google_Exception: '.$e->getErrors()[0]['message'].': '.$e->getLine());
        $this->logger->flush();
    } 
  }  
    
    
    

}