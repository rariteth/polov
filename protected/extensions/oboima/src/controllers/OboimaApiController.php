<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\controllers;

use FController;
use oboima\api\OboimaApiLogger;
use oboima\api\OrderApi;
use oboima\api\Response;
use Yii;

class OboimaApiController extends FController
{
  /**
   * @var OboimaApiLogger
   */
  private $logger;

  /**
   * @throws \CException
   */
  public function init()
  {
    $this->logger = new OboimaApiLogger();
  }

  public function actionOrder()
  {
    $api = new OrderApi();
    $response = $api->importOrder();

    $response->render();
  }

  public function actionInvoice()
  {
    $this->fakeResponse();
  }

  public function actionMessage()
  {
    $this->fakeResponse();
  }

  public function actionManagers()
  {
    $this->fakeResponse();
  }

  public function actionUserCreate()
  {
    $this->fakeResponse();
  }

  public function actionUserUpdate()
  {
    $this->fakeResponse();
  }

  public function actionToken()
  {
    $this->fakeResponse();
  }

  protected function fakeResponse()
  {
    $response = new Response();
    $response->success('OK');
    $response->render();
  }


  protected function beforeAction($action)
  {
    $this->logger->logInput();
    ob_start();
    return parent::beforeAction($action);
  }

  protected function afterAction($action)
  {
    parent::afterAction($action);
    $output = ob_get_flush();
    $this->logger->logOutput($output);
  }
}