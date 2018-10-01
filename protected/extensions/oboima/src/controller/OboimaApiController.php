<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace oboima\controller;

use FController;
use oboima\api\OboimaApi;
use oboima\api\OboimaApiLogger;
use oboima\api\response\JsonResponse;
use oboima\api\response\XmlResponse;

class OboimaApiController extends FController
{
  /**
   * @var OboimaApiLogger
   */
  private $logger;

  /**
   * @var OboimaApi
   */
  private $api;

  /**
   * @throws \CException
   */
  public function init()
  {
    $this->logger = new OboimaApiLogger();
    $this->api = OboimaApi::getInstance();
  }

  public function actionOrder()
  {
    $response = $this->api->importOrderFrom1C();
    $response->render();
  }

  public function actionInvoice()
  {
      $response = $this->api->importInvoiceFrom1c();
      $response->render();
  }

  public function actionMessage()
  {
      $response = $this->api->importMessageFrom1c();
      $response->render();
  }

  public function actionManagers()
  {
    $this->fakeResponse();
  }

  public function actionUserCreate()
  {
      $response = $this->api->importUserFrom1c();
      $response->render();
  }

  public function actionUserUpdate()
  {
      $response = $this->api->importUserFrom1c();
      $response->render();
  }

  public function actionToken()
  {
      $response = $this->api->importTokenFrom1c();
      $response->render();
  }

  public function actionMoreMessages($orderGuid)
  {
    $response = new JsonResponse();
    $messages = [];

    $data = [
      'guid' => 'a03646d7-8c6a-11e5-9dbf-005056af0002',
      'date' => date('Y-m-d H:i:s'), //'2015-11-16 17:21:00',
      'order_guid' => $orderGuid,
      'customer_guid' => '35a74c79-8ad1-11e5-970a-005056af0002',
      'manager_guid' => '09f2d5bc-98a2-11df-820a-90e6ba9d21e5',
      'detail' => 'Тест',
      'status' => '',
      'reciever' => 0,
      'read' => 0,
      'userread' => 0,
      'in1c' => 1,
      'type' => 1,
      'manager_photo' => '/f/user/nastya.png',
      'manager_name' => 'Сергей Грехов',
      'manager_phone' => '222',
      'manager_position' => 'Директор',
      'reload' => 0,
      'predeffined_message' => 0];

    $data['fulltime'] = date('H:i:s', strtotime($data['date']));
    $data['time'] = date('H:i', strtotime($data['date']));
    $data['date'] = date('Y-m-d', strtotime($data['date']));
    $messages[] = $data;

    $response->success($messages);
    $response->addAttribute('total', count($messages));
    $response->render();
  }

  public function actionMakeMessageRead()
  {
      //
  }

  protected function fakeResponse()
  {
    $response = new XmlResponse();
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
    $output = ob_get_contents();
    $this->logger->logOutput($output);
  }
}
