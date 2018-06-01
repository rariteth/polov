<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\onTime\api;

use stdClass;

class Delivery
{
  /**
   * @var DeliveryType
   */
  private $deliveryType;

  private $tariffId;
  private $TariffName;
  private $TotalCost;
  private $weightCost;
  private $moneyTransferCost;
  private $insuranceCost;
  private $deliveryPeriodMin;
  private $deliveryPeriodMax;

  static function createFromStd(stdClass $std)
  {
    $instance = new static();

    if( isset($std->DeliveryType_id) )
      $instance->setDeliveryType($std->DeliveryType_id);

    if( isset($std->TariffID) )
      $instance->setTariffId($std->TariffID);

    if( isset($std->TariffName) )
      $instance->setTariffName($std->TariffName);

    if( isset($std->TotalCost) )
      $instance->setTotalCost($std->TotalCost);

    if( isset($std->WeightCost) )
      $instance->setWeightCost($std->WeightCost);

    if( isset($std->MoneyTransferCost) )
      $instance->setMoneyTransferCost($std->MoneyTransferCost);

    if( isset($std->InsuranceCost) )
      $instance->setInsuranceCost($std->InsuranceCost);

    if( isset($std->DeliveryPeriodMin) )
      $instance->setDeliveryPeriodMin($std->DeliveryPeriodMin);

    if( isset($std->DelliveryPeriodMax) )
      $instance->setDeliveryPeriodMax($std->DelliveryPeriodMax);

    return $instance;
  }

  /**
   * @return DeliveryType
   */
  public function getDeliveryType()
  {
    return $this->deliveryType;
  }

  /**
   * @param mixed $deliveryTypeId
   */
  public function setDeliveryType($deliveryTypeId)
  {
    $this->deliveryType = new DeliveryType($deliveryTypeId);
  }

  /**
   * @return mixed
   */
  public function getTariffId()
  {
    return $this->tariffId;
  }

  /**
   * @param mixed $tariffId
   */
  public function setTariffId($tariffId)
  {
    $this->tariffId = $tariffId;
  }

  /**
   * @return mixed
   */
  public function getTariffName()
  {
    return $this->TariffName;
  }

  /**
   * @param mixed $TariffName
   */
  public function setTariffName($TariffName)
  {
    $this->TariffName = $TariffName;
  }

  /**
   * @return mixed
   */
  public function getTotalCost()
  {
    return ceil($this->TotalCost);
  }

  /**
   * @param mixed $TotalCost
   */
  public function setTotalCost($TotalCost)
  {
    $this->TotalCost = $TotalCost;
  }

  /**
   * @return mixed
   */
  public function getWeightCost()
  {
    return $this->weightCost;
  }

  /**
   * @param mixed $weightCost
   */
  public function setWeightCost($weightCost)
  {
    $this->weightCost = $weightCost;
  }

  /**
   * @return mixed
   */
  public function getMoneyTransferCost()
  {
    return $this->moneyTransferCost;
  }

  /**
   * @param mixed $moneyTransferCost
   */
  public function setMoneyTransferCost($moneyTransferCost)
  {
    $this->moneyTransferCost = $moneyTransferCost;
  }

  /**
   * @return mixed
   */
  public function getInsuranceCost()
  {
    return $this->insuranceCost;
  }

  /**
   * @param mixed $insuranceCost
   */
  public function setInsuranceCost($insuranceCost)
  {
    $this->insuranceCost = $insuranceCost;
  }

  /**
   * @return mixed
   */
  public function getDeliveryPeriodMin()
  {
    return $this->deliveryPeriodMin;
  }

  /**
   * @param mixed $deliveryPeriodMin
   */
  public function setDeliveryPeriodMin($deliveryPeriodMin)
  {
    $this->deliveryPeriodMin = $deliveryPeriodMin;
  }

  /**
   * @return mixed
   */
  public function getDeliveryPeriodMax()
  {
    return $this->deliveryPeriodMax;
  }

  /**
   * @param mixed $deliveryPeriodMax
   */
  public function setDeliveryPeriodMax($deliveryPeriodMax)
  {
    $this->deliveryPeriodMax = $deliveryPeriodMax;
  }
}
