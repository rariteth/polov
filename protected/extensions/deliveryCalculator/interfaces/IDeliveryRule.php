<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\deliveryCalculator\interfaces;

use argilla\order\interfaces\IDelivery;

interface IDeliveryRule extends IDelivery, \JsonSerializable
{

  /**
   * @param $name
   */
  public function setName($name);

  /**
   * @return string
   */
  public function getName();

}