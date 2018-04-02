<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\onTime;

class Parcel
{
  private $width;

  private $height;

  private $length;

  private $weight;

  private $declaredPrice;

  /**
   * наложенный платеж
   */
  private $cashOnDelivery;

  /**
   * @return mixed
   */
  public function getWidth()
  {
    return $this->width;
  }

  /**
   * @param mixed $width
   */
  public function setWidth($width)
  {
    $this->width = $width;
  }

  /**
   * @return mixed
   */
  public function getHeight()
  {
    return $this->height;
  }

  /**
   * @param mixed $height
   */
  public function setHeight($height)
  {
    $this->height = $height;
  }

  /**
   * @return mixed
   */
  public function getLength()
  {
    return $this->length;
  }

  /**
   * @param mixed $length
   */
  public function setLength($length)
  {
    $this->length = $length;
  }

  /**
   * @return mixed
   */
  public function getWeight()
  {
    return $this->weight;
  }

  /**
   * @param mixed $weight
   */
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }

  /**
   * @return mixed
   */
  public function getDeclaredPrice()
  {
    return $this->declaredPrice;
  }

  /**
   * @param mixed $declaredPrice
   */
  public function setDeclaredPrice($declaredPrice)
  {
    $this->declaredPrice = $declaredPrice;
  }

  /**
   * @return mixed
   */
  public function getCashOnDelivery()
  {
    return $this->cashOnDelivery;
  }

  /**
   * @param mixed $cashOnDelivery
   */
  public function setCashOnDelivery($cashOnDelivery)
  {
    $this->cashOnDelivery = $cashOnDelivery;
  }

  public function validate()
  {
    if( empty($this->getHeight()) )
      throw new ParcelsNotValidException('Не задана высота');

    if( empty($this->getWeight()) )
      throw new ParcelsNotValidException('Не задана ширина');

    if( empty($this->getLength()) )
      throw new ParcelsNotValidException('Не задана длинна');

    if( empty($this->getWeight()) )
      throw new ParcelsNotValidException('Не задан вес');
  }
}