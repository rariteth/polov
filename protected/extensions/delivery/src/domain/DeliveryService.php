<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\domain;

use argilla\ext\delivery\contracts\IDeliveryService;
use argilla\ext\delivery\contracts\IDeliveryTariff;

class DeliveryService implements IDeliveryService
{
  private $name;

  private $logo;

  /** @var  IDeliveryTariff[] */
  private $tariffs;

  public static function create($name, $tariffs = [], $logo = null)
  {
    $service = new static();
    $service->name = $name;
    $service->tariffs = $tariffs;
    $service->logo = $logo;
    return $service;
  }

  /**
   * @return mixed
   */
  public function getName()
  {
    return $this->name;
  }

  /**
   * @return mixed
   */
  public function getLogo()
  {
    return $this->logo;
  }

  /**
   * @return IDeliveryTariff[]
   */
  public function getTariffs()
  {
    return $this->tariffs;
  }

  /**
   * @param IDeliveryTariff $tariff
   * @return void
   */
  public function addTariff(IDeliveryTariff $tariff)
  {
    $this->tariffs[] = $tariff;
  }

  /**
   * Возвращает тариф с минимальной ценой
   * @return IDeliveryTariff
   */
  public function getTariffLowestPrice()
  {
    $tariffs = $this->getTariffs();

    /**
     * @param IDeliveryTariff $min
     * @param IDeliveryTariff $tariff
     * @return mixed
     */
    $callback = function($min, $tariff) {
      return ($min->getMinCost() < $tariff->getMinCost()) ? $min : $tariff;
    };
    return array_reduce($tariffs, $callback, reset($tariffs));
  }
}