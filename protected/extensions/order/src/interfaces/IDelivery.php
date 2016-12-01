<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */


namespace argilla\order\interfaces;


interface IDelivery
{
  /**
   * @return mixed
   */
  public function getTypeId();

  /**
   * @return mixed
   */
  public function getAddress();

  /**
   * @return mixed
   */
  public function getSum();

  public function setAddress($address);

  public function setSum($sum);

  public function setTypeId($typeId);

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
}