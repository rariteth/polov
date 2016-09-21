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
        $this->import(Yii::app()->request->getQuery('filename'));
        break;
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
    echo "zip=no\nfile_limit=500000\n";

    if( Yii::app()->request->getQuery('version') )
      echo "sessid=".Yii::app()->session->get('sessid')."\nversion=2.08\n";

    Yii::app()->end();
  }

  protected function export()
  {
    $this->logger->log('Выгрузка заказов', true);

    $this->checkAuth();
    $exportOrderManager = new ExportOrderManager();
    $exportOrderManager->prepareExport();
    $exportOrderManager->export();
    Yii::app()->session->close();
    $exportOrderManager->render();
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

  protected function import($filename)
  {
    //$this->checkAuth();
    $this->logger->log('Получение файла '.$filename, true);
    $this->logger->log('File: '.print_r($_FILES, true), true);
    $this->logger->log('Post: '.print_r($_POST, true), true);
    $this->logger->log('Raw: '.print_r(Yii::app()->request->getRawBody(), true), true);
    $this->logger->log('Globals: '.print_r($GLOBALS, true), true);

    //$file = CUploadedFile::getInstanceByName($filename);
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
    foreach ($_SERVER as $key => $value) {
      if (strpos($key, 'HTTP_') === 0) {
        $headers[str_replace(' ', '', ucwords(str_replace('_', ' ', strtolower(substr($key, 5)))))] = $value;
      }
    }

    return $headers;
  }
}