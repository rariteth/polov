<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CreditSystem
{
  const BUY_ON_CREDIT = 'buy_on_credit';

  const RUSSIAN_STANDARD = 'russian_standard';

  const DIRECT_CREDIT = 'direct_credit';

  public function init()
  {

  }

  public static function getUrlList($orderId)
  {
    $list = [];
    $list['Оформить кредит через систему "КупиВкредит"'] =  Yii::app()->credit->createUrl(CreditSystem::BUY_ON_CREDIT, $orderId, true);
    $list['Оформить кредит через систему "Директ Кредит"'] =  Yii::app()->credit->createUrl(CreditSystem::DIRECT_CREDIT, $orderId, true);
    $list['Оформить кредит в банке "Русский Стандарт"'] =  Yii::app()->credit->createUrl(CreditSystem::RUSSIAN_STANDARD, $orderId, true);

    return $list;
  }

  /**
   * @param $creditSystemType
   * @param $orderId
   * @param bool $absolutely
   *
   * @return string
   */
  public function createUrl($creditSystemType, $orderId, $absolutely = false)
  {
    $route = 'creditSystem/index';
    $params = ['creditSystemType' => $creditSystemType, 'encryptedOrderId' => Utils::encrypt($orderId)];

    return $absolutely ? Yii::app()->controller->createAbsoluteUrl($route, $params) : Yii::app()->controller->createUrl($route, $params);
  }
}