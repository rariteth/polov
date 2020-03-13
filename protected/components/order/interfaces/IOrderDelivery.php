<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\interfaces;

interface IOrderDelivery extends IDelivery
{
  /**
   * @return mixed
   */
  public function getAddress();

  public function setAddress($address);

  public function isFree();

  /**
   * @param boolean $free
   */
  public function setFree($free);

  /**
   * @param $name
   */
  public function setName($name);

  /**
   * @return string
   */
  public function getName();

  public function isEmpty();

  public function getDistance();

  public function setDistance($distance);

  public function setPickpointId($id);

  public function getPickpointId();
}