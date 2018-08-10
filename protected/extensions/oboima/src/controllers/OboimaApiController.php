<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\controllers;

use FController;
use oboima\api\OrderApi;
use oboima\api\Response;
use Yii;

class OboimaApiController extends FController
{
  public function actionOrder()
  {
    $api = new OrderApi();
    $response = $api->importOrder();

    $response->render();
    Yii::app()->end();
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
}