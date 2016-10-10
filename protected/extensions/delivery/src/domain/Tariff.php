<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\domain;

use argilla\ext\delivery\contracts\IDeliveryTariff;


class Tariff implements IDeliveryTariff
{
  /** @var  string */
  private $name;

  /** @var  float */
  private $minCost;

  /** @var  float */
  private $maxCost;

  /** @var  \DateTime */
  private $minDate;

  /** @var  \DateTime */
  private $maxDate;

  /**
   * @param $data
   * @return static
   */
  public static function createFromArray($data)
  {
    $tariff = new static();
    foreach($data as $property => $value)
    {
      if(property_exists($tariff, $property))
        $tariff->{$property} = $value;
    }
    return $tariff;
  }

  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }

  /**
   * @param string $name
   * @return $this
   */
  public function setName($name)
  {
    $this->name = $name;
    return $this;
  }

  /**
   * @return float
   */
  public function getMinCost()
  {
    return $this->minCost;
  }

  /**
   * @param float $minCost
   * @return $this
   */
  public function setMinCost($minCost)
  {
    $this->minCost = floatval($minCost);
    return $this;
  }

  /**
   * @return float
   */
  public function getMaxCost()
  {
    return $this->maxCost;
  }

  /**
   * @param float $maxCost
   * @return $this
   */
  public function setMaxCost($maxCost)
  {
    $this->maxCost = floatval($maxCost);
    return $this;
  }

  /**
   * @return \DateTime
   */
  public function getMinDate()
  {
    return $this->minDate;
  }

  /**
   * @param \DateTime $minDate
   * @return $this
   */
  public function setMinDate(\DateTime $minDate)
  {
    $this->minDate = $minDate;
    return $this;
  }

  /**
   * @return \DateTime
   */
  public function getMaxDate()
  {
    return $this->maxDate;
  }

  /**
   * @param \DateTime $maxDate
   * @return $this
   */
  public function setMaxDate(\DateTime $maxDate)
  {
    $this->maxDate = $maxDate;
    return $this;
  }
}