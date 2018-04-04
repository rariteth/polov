<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\deliveryCalculator\domains;

class DeliveryRule implements \JsonSerializable
{
  protected $typeId;

  protected $name;

  protected $typeName;

  protected $priority;

  protected $freeLimit;

  protected $deliveryPrice;

  protected $freeDelivery;

  protected $minimalOrderSum;

  protected $assignmentId;

  protected $distancePrice;

  protected $productIdList;

  protected $deliveryInfo;

  /**
   * @return mixed
   */
  public function getDeliveryInfo()
  {
    return $this->deliveryInfo;
  }

  /**
   * @param mixed $deliveryInfo
   */
  public function setDeliveryInfo($deliveryInfo)
  {
    $this->deliveryInfo = $deliveryInfo;
  }

  /**
   * @return mixed
   */
  public function getAssignmentId()
  {
    return $this->assignmentId;
  }

  /**
   * @param mixed $assignmentId
   */
  public function setAssignmentId($assignmentId)
  {
    $this->assignmentId = $assignmentId;
  }

  /**
   * @return mixed
   */
  public function getTypeId()
  {
    return $this->typeId;
  }

  /**
   * @param mixed $typeId
   */
  public function setTypeId($typeId)
  {
    $this->typeId = $typeId;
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
  public function getTypeName()
  {
    return $this->typeName;
  }

  /**
   * @param mixed $typeName
   */
  public function setTypeName($typeName)
  {
    $this->typeName = $typeName;
  }

  /**
   * @param mixed $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }

  /**
   * @return mixed
   */
  public function getPriority()
  {
    return $this->priority;
  }

  /**
   * @param mixed $priority
   */
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }

  /**
   * @return mixed
   */
  public function getFreeLimit()
  {
    return $this->freeLimit;
  }

  /**
   * @param mixed $freeLimit
   */
  public function setFreeLimit($freeLimit)
  {
    $this->freeLimit = floatval($freeLimit);
  }

  /**
   * @return mixed
   */
  public function getDistancePrice()
  {
    return $this->distancePrice;
  }

  /**
   * @param mixed $distancePrice
   */
  public function setDistancePrice($distancePrice)
  {
    $this->distancePrice = floatval($distancePrice);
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
  public function isFreeDelivery()
  {
    return $this->freeDelivery;
  }

  /**
   * @param boolean $freeDelivery
   */
  public function setFreeDelivery($freeDelivery)
  {
    $this->freeDelivery = boolval(intval($freeDelivery));
  }

  /**
   * @return mixed
   */
  public function getMinimalOrderSum()
  {
    return $this->minimalOrderSum;
  }

  /**
   * @param mixed $minimalOrderSum
   */
  public function setMinimalOrderSum($minimalOrderSum)
  {
    $this->minimalOrderSum = floatval($minimalOrderSum);
  }

  /**
   * @param mixed $deliveryPrice
   */
  public function setDeliveryPrice($deliveryPrice)
  {
    $this->deliveryPrice = floatval($deliveryPrice);
  }

  public function setProductIdList($productIdList)
  {
    $this->productIdList = $productIdList;
  }

  public function getProductIdList()
  {
    return $this->productIdList;
  }

  public function jsonSerialize()
  {
    return [
      'price' => $this->getDeliveryPrice(),
      'minimalPrice' => $this->getMinimalOrderSum(),
      //'freeDeliveryPrice' => $this->getDeliveryPrice(),
      'freeDeliveryPrice' => 0,
      'freeDelivery' => $this->isFreeDelivery(),
      'distancePrice' => $this->getDistancePrice(),
      'deliveryInfo' => $this->getDeliveryInfo()
    ];
  }
}