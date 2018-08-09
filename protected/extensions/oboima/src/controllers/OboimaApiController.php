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
use Yii;

class OboimaApiController extends FController
{
  public function actionOrder()
  {
    $api = new OrderApi();
    $api->importOrder();
    Yii::app()->end();
  }
}