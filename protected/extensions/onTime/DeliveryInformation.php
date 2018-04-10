<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\onTime;

class DeliveryInformation
{
  private $deliveryPrice;

  private $deliveryMinPeriod;

  private $deliveryMaxPeriod;

  private $valid;

  /**
   * @param bool $valid
   */
  public function setValid(bool $valid)
  {
    $this->valid = $valid;
  }

  public function isValid()
  {
     return $this->valid;
  }

  /**
   * @param mixed $deliveryPrice
   */
  public function setDeliveryPrice($deliveryPrice)
  {
    $this->deliveryPrice = $deliveryPrice;
  }

  /**
   * @param mixed $deliveryMinPeriod
   */
  public function setDeliveryMinPeriod($deliveryMinPeriod)
  {
    $this->deliveryMinPeriod = $deliveryMinPeriod;
  }

  /**
   * @param mixed $deliveryMaxPeriod
   */
  public function setDeliveryMaxPeriod($deliveryMaxPeriod)
  {
    $this->deliveryMaxPeriod = $deliveryMaxPeriod;
  }

  /**
   * @return mixed
   */
  public function getDeliveryPrice()
  {
    return $this->deliveryPrice;
  }

  /**
   * @return mixed
   */
  public function getDeliveryMinPeriod()
  {
    return $this->deliveryMinPeriod;
  }

  /**
   * @return mixed
   */
  public function getDeliveryMaxPeriod()
  {
    return $this->deliveryMaxPeriod;
  }

  public function getDeliveryPeriodText()
  {
    $deliveryTime = [];

    if( $this->deliveryMinPeriod )
      $deliveryTime[] = $this->deliveryMinPeriod;

    if( $this->deliveryMaxPeriod )
      $deliveryTime[] = $this->deliveryMaxPeriod;

    if( !empty($deliveryTime) )
    {
      if( $this->deliveryMinPeriod == $this->deliveryMaxPeriod )
        return $this->deliveryMaxPeriod;

      return implode('-', $deliveryTime);
    }

    return null;
  }
}