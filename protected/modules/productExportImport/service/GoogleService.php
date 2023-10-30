<?php
namespace argilla\modules\productExportImport\service;

class GoogleService 
{
  
  private $credentials='polov-84392-146daf0b10dd.json';
    
  private $spreadsheetId='1qgJ2Maj5_9EQv5Xz6p7dK18g0bb84kNa0qFdWy69-Aw';
    
  public $service;
    
  public function __construct()
  {
    // Подключаем клиент Google таблиц
    require_once(\GlobalConfig::instance()->rootPath . '/vendor/google/gsheets/vendor/autoload.php');
      
    //ключ
    putenv('GOOGLE_APPLICATION_CREDENTIALS='.__DIR__.'/../'.$this->credentials);

    // Создаем новый клиент
    $client = new \Google_Client();

    // Устанавливаем полномочия
    $client->useApplicationDefaultCredentials();

    // Добавляем область доступа к чтению, редактированию, созданию и удалению таблиц
    $client->addScope('https://www.googleapis.com/auth/spreadsheets');
      
    $this->service = new \Google_Service_Sheets($client);
  }
    
    
  public function getId(){
      
   return $this->spreadsheetId;
  }
    
    
  public function getSheets(){
      
    foreach($this->service->spreadsheets->get($this->spreadsheetId)->getSheets() as $sheet) {

        $sheets[$sheet->getProperties()->title]=$sheet->getProperties()->sheetId;
    }
      
   return $sheets;
  }
    
 public function appendValues($values,$range){
      
    $request= new \Google_Service_Sheets_ValueRange();

    $request->setValues($values);

    return $this->service->spreadsheets_values->append($this->spreadsheetId,$range,$request,['valueInputOption' => 'USER_ENTERED']);
 }
    
 public function setRequestUpdate($requests){
      
    $batchUpdateRequest = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest([
        'requests' => $requests
    ]);

    return $this->service->spreadsheets->batchUpdate($this->spreadsheetId,$batchUpdateRequest); 
 }
}