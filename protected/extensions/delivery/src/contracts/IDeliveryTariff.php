<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\contracts;

interface IDeliveryTariff
{
  /**
   * Название тарифа
   * @return string
   */
  public function getName();

  /**
   * Минимальная цена
   * @return float
   */
  public function getMinCost();

  /**
   * Максимальная цена
   * @return float
   */
  public function getMaxCost();

  /**
   * Минимальная дата доставки
   * @return \DateTime
   */
  public function getMinDate();

  /**
   * Максимальная дата доставки
   * @return \DateTime
   */
  public function getMaxDate();
}