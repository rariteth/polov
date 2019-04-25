<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\ext\retailCrm\components\RetailCrmXml;
use argilla\ext\retailCrm\components\api\RetailCrmApi;

class RetailCrmCommand extends CConsoleCommand
{
  public function actionRefreshIcml($serverName = null)
  {
    $_SERVER['SERVER_NAME'] = $serverName ? $serverName : env('APP_NAME');

    $retailCrmXml = new RetailCrmXml();
    $retailCrmXml->getBuilder()->alwaysForce = true;
    $retailCrmXml->buildXml();
  }

  public function actionCreateOrder($orderId)
  {
    $repository = new \argilla\order\repository\OrderRepository();
    if( !($order = $repository->getOrderById($orderId)) )
      throw new RuntimeException('Не удалось получить заказ с id'.$orderId);

    $retailCrmManager = new RetailCrmApi(true);
    $retailCrmManager->createOrder($order);
  }
}