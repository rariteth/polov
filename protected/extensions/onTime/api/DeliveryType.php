<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\onTime\api;

/**
 * Class DeliveryType
 *
 * 9 Москва - А107
 * 13 А107 - вся Россия
 * 14 xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
 * 15 Ленинград (на следующий день)
 * 16 Почта России
 */
class DeliveryType
{
  const DELIVERY_TYPE_TO_A107 = 9;

  private $deliveryType;

  public function __construct($deliveryType)
  {
    $this->deliveryType = $deliveryType;
  }

  public function isToA107()
  {
    return $this->deliveryType == self::DELIVERY_TYPE_TO_A107;
  }
}