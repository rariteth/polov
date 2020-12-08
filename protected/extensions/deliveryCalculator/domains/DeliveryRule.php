<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\deliveryCalculator\domains;

use argilla\deliveryCalculator\interfaces\IDeliveryRule;

class DeliveryRule implements IDeliveryRule
{
  protected $typeId;

  protected $name;

  protected $typeName;

  protected $priority;

  protected $freeLimit;

  protected $price;

  protected $free;

  protected $minimalOrderSum;

  protected $assignmentId;

  protected $distancePrice;

  protected $productIdList;

  protected $minPeriod;

  protected $maxPeriod;

  protected $valid;

  protected $customFields;

  protected $dependentSum = [];

  /**
   * @param $field
   * @param $value
   */
  public function setCustomField($field, $value)
  {
    $this->customFields[$field] = $value;
  }

  /**
   * @param $field
   *
   * @return mixed
   */
  public function getCustomField($field)
  {
    return $this->customFields[$field];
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
  public function getPrice()
  {
    return $this->price;
  }

  /**
   * @param mixed $deliveryPrice
   */
  public function setPrice($deliveryPrice)
  {
    $this->price = floatval($deliveryPrice);
  }

  /**
   * @return mixed
   */
  public function isFree()
  {
    return $this->free;
  }

  /**
   * @param boolean $value
   */
  public function setFree($value)
  {
    $this->free = (boolean)$value;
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

  public function setProductIdList($productIdList)
  {
    $this->productIdList = $productIdList;
  }

  public function getProductIdList()
  {
    return $this->productIdList;
  }

  /**
   * @return mixed
   */
  public function getMinPeriod()
  {
    return $this->minPeriod;
  }

  /**
   * @param mixed $minPeriod
   */
  public function setMinPeriod($minPeriod)
  {
    $this->minPeriod = $minPeriod;
  }

  /**
   * @return mixed
   */
  public function getMaxPeriod()
  {
    return $this->maxPeriod;
  }

  /**
   * @param mixed $maxPeriod
   */
  public function setMaxPeriod($maxPeriod)
  {
    $this->maxPeriod = $maxPeriod;
  }

  public function isValid()
  {
    return $this->valid;
  }

  public function noValid()
  {
    $this->valid = false;
  }

  public function valid()
  {
    $this->valid = true;
  }

  /**
   * @return array
   */
  public function getDependentSum(): array
  {
    return $this->dependentSum;
  }

  /**
   * @param array $dependentSum
   */
  public function setDependentSum(array $dependentSum): void
  {
    $this->dependentSum = $dependentSum;
  }

  public function jsonSerialize()
  {
    return [
      'price' => $this->getPrice(),
      'minimalPrice' => $this->getMinimalOrderSum(),
      'freeDeliveryPrice' => $this->getPrice(),
      //'freeDeliveryPrice' => 0,
      'freeDelivery' => $this->isFree(),
      'distancePrice' => $this->getDistancePrice(),
      'customFields' => $this->customFields,
      'valid' => $this->valid
    ];
  }
}