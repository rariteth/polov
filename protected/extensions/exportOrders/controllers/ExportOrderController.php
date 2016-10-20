<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 * Подключается в frontend.php
 * 'controllerMap' => [
 *   'exportOrder' => 'frontend.extensions.exportOrders.controllers.ExportOrderController'
 * ]
 * Роут:
 * 'exportOrders' => ['exportOrder/index', 'pattern' => 'orders_export'],
 */
Yii::import('frontend.extensions.exportOrders.ExportOrderManager');
Yii::import('frontend.extensions.exportOrders.components.*');
Yii::import('frontend.share.components.FileLogManager');
Yii::import('frontend.extensions.importFrom1C.OrderImport');
Yii::import('frontend.share.components.*');
/**
 * Class ExportOrderController
 */
class ExportOrderController extends FController
{
  /**
   * @var FileLogManager
   */
  protected $logger;

  protected $importBufferPath = 'f/import_from_1c/order_input_buffer/';

  protected $importPath = 'f/import_from_1c/order/';

  protected $fileLimit = '204800';

  protected $commerceMLVersion = '2.09';

  // Схема работы с zip пока не рабочая
  protected $willProcessZip = false;

  public function actionIndex()
  {
    $this->logger = new FileLogManager('export_orders.log', true, false);
    $this->logger->showLog = false;

    try
    {
      $this->process();
    }
    catch(ExchangeErrorException $e)
    {
      $this->logger->error($e->getMessage());
      echo $e->getMessage();
    }
  }

  protected function process()
  {
    //throw new ExchangeErrorException("Bad request");

    if( Yii::app()->request->getQuery('type') != 'sale' )
    {
      throw new ExchangeErrorException("Allow only type = sale");
    }

    //$this->logger->log('Header: '.print_r($this->getHeaders(), true), true);
    //$this->logger->log('Get: '.print_r($_GET, true), true);

    switch(Yii::app()->request->getQuery('mode'))
    {
      case 'checkauth':
        $this->auth();
        break;

      case 'init':
        $this->configure();
        break;

      case 'query':
        $this->export();
        break;

      case 'success':
        $this->success();
      break;

      case 'file':
        $this->readFile(Yii::app()->request->getQuery('filename'));
      break;

      case 'import':
        $this->importFile(Yii::app()->request->getQuery('filename'));
      break;

      default:
        throw new ExchangeErrorException("Bad request");
    }

    throw new ExchangeErrorException("Bad request");
  }

  protected function auth()
  {
    Yii::app()->session['sessid'] = md5('1234412341234');
    //Yii::app()->session['sessid'] = md5(microtime().'1234412341234');

    $response = "success\n";
    $response .= "PHPSESSID\n";
    $response .= Yii::app()->session->sessionID."\n";
    $response .= "sessid=".Yii::app()->session['sessid']."\n";

    $this->response('Авторизация', $response);
  }

  protected function configure()
  {
    $this->checkAuth();

    $response = "zip=".($this->willProcessZip ? 'yes': 'no')."\nfile_limit=".trim($this->fileLimit, ' ')."\n";

    if( Yii::app()->request->getQuery('version') )
      $response .= "sessid=".Yii::app()->session->get('sessid')."\nversion=".$this->commerceMLVersion."\n";

    $this->response('Инициализация обмена', $response);
  }

  protected function export()
  {
    $this->logger->log('Начало выгрузки', true);
    $this->checkAuth();
    $exportOrderManager = new ExportOrderManager();
    $exportOrderManager->prepareExport();
    $exportOrderManager->export();
    $exportOrderManager->render();

    //Костыль который убирает зацикливание 1С
    $this->fix1CLoop();

    $this->response('Выгрузка завершена', 'Отдан файл: <a href="'.Yii::app()->request->hostInfo.$exportOrderManager->getFileName().'">'.$exportOrderManager->getFileName().'</a>', false);
  }

  protected function success()
  {
    $this->checkAuth();
    $exportOrderManager = new ExportOrderManager();
    $exportOrderManager->finishExport();
    $response = "success\n";
    $this->response('Говорим об успешной выгрузке', $response);
  }

  protected function readFile($filename)
  {
    $this->checkAuth();

    $filePath = ImportHelper::createPath(
      GlobalConfig::instance()->rootPath,
      $this->importBufferPath,
      $filename
    );

    file_put_contents($filePath, Yii::app()->request->getRawBody(), FILE_APPEND);

    $response = "success\n";
    $this->response('Получение файла '.$filename, $response);
  }

  protected function importFile($filename)
  {
    $this->checkAuth();

    $filePath = ImportHelper::createPath(
      GlobalConfig::instance()->rootPath,
      $this->importBufferPath,
      $filename
    );

    $newFilePath = ImportHelper::createPath(
      GlobalConfig::instance()->rootPath,
      $this->importPath,
      $filename
    );

    $message = 'Импорт файла '.$filename;

    try
    {
      ImportHelper::removeFile($filePath, $newFilePath);
      $this->response($message, "success\n", false, false);
    }
    catch(Exception $e)
    {
      $message .= PHP_EOL.'Ошибка: '.$e->getMessage();
      $this->response($message, "failure\n", true, false);
      throw $e;
    }

    Utils::finishRequest();
    $import = new OrderImport();
    $import->logger = $this->logger;
    $import->run();
    Yii::app()->end();
  }

  protected function checkAuth()
  {
    $sessionId = Yii::app()->session->get('sessid');
    if( empty($sessionId) || $sessionId != Yii::app()->request->getQuery('sessid') )
      throw new ExchangeErrorException("Authorization error");
  }

  protected function getHeaders()
  {
    $headers = array();
    foreach($_SERVER as $key => $value)
    {
      if( strpos($key, 'HTTP_') === 0 )
      {
        $headers[str_replace(' ', '', ucwords(str_replace('_', ' ', strtolower(substr($key, 5)))))] = $value;
      }
    }

    return $headers;
  }

  protected function fix1CLoop()
  {
    $step = 2;
    if( Yii::app()->session->get('attemptCounter', 0) >= $step )
    {
      Yii::app()->session['attemptCounter'] = 0;
      $this->logger->log("Прервана цикличность запросов на ".$step."-м обращение");
      $this->success();
    }

    Yii::app()->session['attemptCounter'] = Yii::app()->session['attemptCounter'] + 1;
  }

  protected function response($message, $response = '', $outResponse = true, $end = true)
  {
    if( !empty($outResponse) )
      echo $response;

    $message .= PHP_EOL.'Запрос: '.PHP_EOL.print_r($_GET, true);
    if( !empty($response) )
      $message .= PHP_EOL.'Ответ: '.PHP_EOL.$response;

    $this->logger->log($message, true);

    if( $end )
      Yii::app()->end();
  }
}