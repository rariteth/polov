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
Yii::import('frontend.share.components.LogService');
Yii::import('frontend.extensions.importFrom1C.OrderImport');
Yii::import('frontend.share.components.*');

/**
 * Class ExportOrderController
 */
class ExportOrderController extends FController
{
  /**
   * @var LogService
   */
  protected $logger;

  protected $importBufferPath = 'f/exchange_1c/orders/import_buffer/';

  protected $importPath = 'f/exchange_1c/orders/import/';

  protected $fileLimit = '204800';

  protected $commerceMLVersion = '2.09';

  // Схема работы с zip пока не рабочая
  protected $willProcessZip = false;

  /**
   * @throws CException
   */
  public function actionIndex()
  {
    $this->logger = new LogService('export_orders.log', false, false);
    $this->logger->showLog = false;

    $this->logger->log(Yii::app()->request->getRequestUri());
    $this->logger->log(Yii::app()->request->getRawBody());

    try
    {
      Yii::import('frontend.extensions.oboimaOrder.src.OboimaOrder');
      $exportOrderManager = new ExportOrderManager();
      $exportOrderManager->setOrderXmlBuilder(new OboimaOrder());
      $this->process($exportOrderManager);
    }
    catch(Exception $exception)
    {
      $logErrorMessage = method_exists($exception, 'getDetailsMessage') ? $exception->getDetailsMessage() : $exception->getMessage();
      $this->logger->error($logErrorMessage);

      echo $exception->getMessage();
    }
  }

  /**
   * @param ExportOrderManager $exportOrderManager
   *
   * @throws ExchangeErrorException
   * @throws CException
   */
  protected function process($exportOrderManager)
  {
    $this->logger->log('rawBody: '.Yii::app()->request->getRawBody().PHP_EOL, true);

    if( Yii::app()->request->getQuery('type') != 'sale' )
    {
      $this->testConnection();
    }

    switch(Yii::app()->request->getQuery('mode'))
    {
      case 'checkauth':
        $this->auth();
        break;

      case 'init':
        $this->configure();
        break;

      case 'query':
        $this->export($exportOrderManager);
        break;

      case 'success':
        $this->success($exportOrderManager);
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

  protected function testConnection()
  {
    if( Yii::app()->request->getQuery('type') != 'catalog' )
      throw new ExchangeErrorException("Not allow type this");
  }

  protected function auth()
  {
    Yii::app()->session['sessid'] = md5('1234233hg431234gs123441hs2341234');
    //Yii::app()->session['sessid'] = md5(microtime().'1234412341234');

    $response = "success\n";
    $response .= "PHPSESSID\n";
    $response .= Yii::app()->session->sessionID."\n";
    $response .= "sessid=".Yii::app()->session['sessid']."\n";

    $this->response('Авторизация', $response);
  }

  /**
   * @throws ExchangeErrorException
   */
  protected function configure()
  {
    $this->checkAuth();

    $response = "zip=".($this->willProcessZip ? 'yes': 'no')."\nfile_limit=".trim($this->fileLimit, ' ')."\n";

    if( Yii::app()->request->getQuery('version') )
      $response .= "sessid=".Yii::app()->session->get('sessid')."\nversion=".$this->commerceMLVersion."\n";

    $this->response('Инициализация обмена', $response);
  }

  /**
   * @param ExportOrderManager $exportOrderManager
   *
   * @throws ExchangeErrorException
   */
  protected function export($exportOrderManager)
  {
    $this->logger->log('Начало выгрузки', true);
    $this->checkAuth();
    $exportOrderManager->prepareExport();
    $exportOrderManager->export();
    $exportOrderManager->render();
    $this->success($exportOrderManager);

    //Костыль который убирает зацикливание 1С
    //$this->fix1CLoop($exportOrderManager);

    $this->response('Выгрузка завершена', 'Отдан файл: <a href="'.Yii::app()->request->hostInfo.$exportOrderManager->getFileName().'">'.$exportOrderManager->getFileName().'</a>', false);
  }

  /**
   * @param ExportOrderManager $exportOrderManager
   *
   * @throws ExchangeErrorException
   */
  protected function success($exportOrderManager)
  {
    $this->checkAuth();
    $exportOrderManager->finishExport();
    $response = "success\n";
    $this->response('Говорим об успешной выгрузке', $response);
  }

  /**
   * @param $filename
   *
   * @throws ExchangeErrorException
   */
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

  /**
   * @param $filename
   *
   * @throws CException
   * @throws ExchangeErrorException
   */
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
      $this->response($message, "success\n", true, false);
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

  /**
   * @throws ExchangeErrorException
   */
  protected function checkAuth()
  {
    $sessionId = Yii::app()->session->get('sessid');
    /*if( empty($sessionId) || $sessionId != Yii::app()->request->getQuery('sessid') )
      throw new ExchangeErrorException("Authorization error");*/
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

  /**
   * @throws ExchangeErrorException
   */
  protected function fix1CLoop($exportOrderManager)
  {
    if( Yii::app()->request->getParam('debug') )
      return;

    $step = 2;
    if( Yii::app()->session->get('attemptCounter', 0) >= $step )
    {
      Yii::app()->session['attemptCounter'] = 0;
      $this->logger->log("Прервана цикличность запросов на ".$step."-м обращение");
      $this->success($exportOrderManager);
    }

    Yii::app()->session['attemptCounter'] = Yii::app()->session['attemptCounter'] + 1;
  }

  protected function response($message, $response = '', $outResponse = true, $end = true)
  {
    if( !empty($outResponse) )
      echo $response;

    $message .= PHP_EOL.'Запрос: '.Yii::app()->request->getQueryString();
    if( !empty($response) )
      $message .= PHP_EOL.'Ответ: '.PHP_EOL.$response;

    $this->logger->log($message.PHP_EOL, true);

    if( $end )
      Yii::app()->end();
  }
}