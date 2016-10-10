<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\domain;

use argilla\ext\delivery\contracts\IPackage;

class Package implements IPackage
{
  /** @var float Вес */
  private $weight;

  /** @var float Объем */
  private $volume;

  /** @var  float Длинна */
  private $length;

  /** @var float Ширина */
  private $width;

  /** @var float Высота */
  private $height;

  /** @var float Стоимость */
  private $cost;

  /**
   * @param $data
   */
  public function __construct($data = [])
  {
    foreach($data as $property => $value)
    {
      if(property_exists($this, $property))
        $this->{$property} = $value;
    }
  }

  /**
   * @return float Вес
   */
  public function getWeight()
  {
    return $this->weight;
  }

  /**
   * @param $weight
   * @return $this
   */
  public function setWeight($weight)
  {
    $this->weight = empty($weight) ? null: floatval($weight);
    return $this;
  }

  /**
   * @return float Объем
   */
  public function getVolume()
  {
    return $this->volume;
  }

  /**
   * @param $volume
   * @return $this
   */
  public function setVolume($volume)
  {
    $this->volume = empty($volume) ? null : floatval($volume);
    return $this;
  }

  /**
   * @return float
   */
  public function getLength()
  {
    return $this->length;
  }

  /**
   * @param float $length
   * @return $this
   */
  public function setLength($length)
  {
    $this->length = $length;
    return $this;
  }

  /**
   * @return float
   */
  public function getWidth()
  {
    return $this->width;
  }

  /**
   * @param  $width
   * @return $this
   */
  public function setWidth($width)
  {
    $this->width = $width;
    return $this;
  }

  /**
   * @return float Высота
   */
  public function getHeight()
  {
    return $this->height;
  }

  /**
   * @param $height
   * @return $this
   */
  public function setHeight($height)
  {
    $this->height = floatval($height);
    return $this;
  }

  /**
   * @return float
   */
  public function getCost()
  {
    return $this->cost;
  }

  /**
   * @param float $cost
   * @return $this
   */
  public function setCost($cost)
  {
    $this->cost = $cost;
    return $this;
  }
}