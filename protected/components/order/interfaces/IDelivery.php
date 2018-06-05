<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\order\interfaces;


interface IDelivery
{
  public function getTypeId();

  public function setTypeId($typeId);

  public function getPrice();

  public function setPrice($price);

  public function isFree();

  public function setFree($value);

  public function getMinPeriod();

  public function setMinPeriod($days);

  public function getMaxPeriod();

  public function setMaxPeriod($days);

  public function isValid();

  public function noValid();

  public function valid();
}