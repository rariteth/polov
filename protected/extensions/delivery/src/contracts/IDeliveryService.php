<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\contracts;

interface IDeliveryService
{
  /**
   * @return string
   */
  public function getName();

  /**
   * @return string
   */
  public function getLogo();

  /**
   * @return IDeliveryTariff[]
   */
  public function getTariffs();

  /**
   * @param IDeliveryTariff $tariff
   * @return mixed
   */
  public function addTariff(IDeliveryTariff $tariff);
}