<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\contracts;

interface IDeliveryRequest
{
  /**
   * Вес посылки
   * @return float | string
   */
  public function getWeight();

  /**
   * Длинна посылки
   * @return string | float
   */
  public function getLength();

  /**
   * Ширина посылки
   * @return string | float
   */
  public function getWidth();

  /**
   * Высота посылки
   * @return string | float
   */
  public function getHeight();

  /**
   * Объем
   * @return string | float
   */
  public function getVolume();

  /**
   * Отправитель
   * @return ICity
   */
  public function getDeliveryFrom();

  /**
   * Место доставки
   * @return ICity
   */
  public function getDeliveryTo();
}