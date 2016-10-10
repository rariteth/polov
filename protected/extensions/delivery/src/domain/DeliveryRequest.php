<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\domain;

use argilla\ext\delivery\contracts\IDeliveryRequest;
use argilla\ext\delivery\contracts\IPackage;
use argilla\ext\delivery\contracts\ICity;

class DeliveryRequest implements IDeliveryRequest
{
  /** @var  ICity */
  private $deliveryFrom;

  /** @var  ICity */
  private $deliveryTo;

  /** @var IPackage[] */
  private $packages = [];

  /**
   * @param ICity $from
   * @param ICity $to
   * @param array $packs
   * @return static
   */
  public static function create(ICity $from, ICity $to, array $packs)
  {
    $request = new static();
    $request->deliveryFrom = $from;
    $request->deliveryTo = $to;
    foreach($packs as $pack)
      $request->addPackage($pack);
    return $request;
  }

  /**
   * @return ICity
   */
  public function getDeliveryFrom()
  {
    return $this->deliveryFrom;
  }

  /**
   * @return ICity
   */
  public function getDeliveryTo()
  {
    return $this->deliveryTo;
  }

  /**
   * @param ICity $deliveryFrom
   * @return $this
   */
  public function setDeliveryFrom(ICity $deliveryFrom)
  {
    $this->deliveryFrom = $deliveryFrom;
    return $this;
  }

  /**
   * @param ICity $deliveryTo
   * @return $this
   */
  public function setDeliveryTo(ICity $deliveryTo)
  {
    $this->deliveryTo = $deliveryTo;
    return $this;
  }

  /**
   * @return array
   */
  public function getPackages()
  {
    return $this->packages;
  }

  public function addPackage(IPackage $package)
  {
    $this->packages[] = $package;
  }

  public function getWeight()
  {
    $weight = null;
    foreach($this->packages as $package)
      $weight += $package->getWeight();
    return $weight;
  }

  public function getVolume()
  {
    $volume = null;
    foreach($this->packages as $package)
      $volume += $package->getVolume();
    return $volume;
  }

  public function getLength()
  {
    $value = null;
    foreach($this->packages as $package)
      $value += $package->getLength();
    return $value;
  }

  public function getWidth()
  {
    $value = null;
    foreach($this->packages as $package)
      $value += $package->getWidth();
    return $value;
  }

  public function getHeight()
  {
    $value = null;
    foreach($this->packages as $package)
      $value += $package->getHeight();
    return $value;
  }
}