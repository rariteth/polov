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
/**
 * Class ExportOrderController
 */
class ExportOrderController extends FController
{
  /**
   * @var FileLogManager
   */
  protected $logger;

  protected $importBufferPath = 'f/import_from_1c/order/input_buffer/';

  protected $importPath = 'f/import_from_1c/order/';

  protected $fileLimit = '204800';

  protected $commerceMLVersion = '2.08';

  public function actionIndex()
  {
    $this->logger = new FileLogManager('export_orders', true, false);
    $this->logger->showLog = false;

    try
    {
      $this->process();
    }
    catch(ExchangeErrorException $e)
    {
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

    $this->logger->log('Header: '.print_r($this->getHeaders(), true), true);
    $this->logger->log('Get: '.print_r($_GET, true), true);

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
    Yii::app()->session['sessid'] = md5(microtime().'1234412341234');

    echo "success\n";
    echo "PHPSESSID\n";
    echo Yii::app()->session->sessionID."\n";
    echo "sessid=".Yii::app()->session['sessid']."\n";
    Yii::app()->end();
  }

  protected function configure()
  {
    $this->checkAuth();
    echo "zip=no\nfile_limit=".trim($this->fileLimit, ' ')."\n";

    if( Yii::app()->request->getQuery('version') )
      echo "sessid=".Yii::app()->session->get('sessid')."\nversion=".$this->commerceMLVersion."\n";

    Yii::app()->end();
  }

  protected function export()
  {
    $this->logger->log('Выгрузка заказов', true);

    $this->checkAuth();
    $exportOrderManager = new ExportOrderManager();
    $exportOrderManager->prepareExport();
    $exportOrderManager->export();
    $exportOrderManager->render();

    //Костыль который убирает зацикливание 1С
    $this->fix1CLoop();

    Yii::app()->end();
  }

  protected function success()
  {
    $this->checkAuth();
    $exportOrderManager = new ExportOrderManager();
    $exportOrderManager->finishExport();
    echo "success\n";
    Yii::app()->end();
  }

  protected function readFile($filename)
  {
    $this->checkAuth();
    $this->logger->log('Получение файла '.$filename, true);
    $this->logger->log('File: '.print_r($_FILES, true), true);
    $this->logger->log('Post: '.print_r($_POST, true), true);
    $this->logger->log('Raw: '.print_r(Yii::app()->request->getRawBody(), true), true);

    $filePath = ImportHelper::createPath(
      GlobalConfig::instance()->rootPath,
      $this->importBufferPath,
      $filename
    );

    file_put_contents($filePath, Yii::app()->request->getRawBody(), FILE_APPEND);
    echo "success\n";
    Yii::app()->end();
  }

  protected function importFile($filename)
  {
    $this->checkAuth();
    $this->logger->log('Импорт файла '.$filename, true);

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

    ImportHelper::removeFile($filePath, $newFilePath);
    echo "success\n";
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
    if( Yii::app()->session->get('attemptCounter', 0)  >= 3 )
    {
      Yii::app()->session['counter'] = 0;
      $this->success();
    }

    Yii::app()->session['counter']++;
  }
}