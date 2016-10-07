<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\domain;

use argilla\ext\delivery\contracts\IDeliveryResponse;
use argilla\ext\delivery\contracts\IDeliveryTariff;

class DeliveryResponse implements IDeliveryResponse
{
  /** @var  mixed */
  private $errors;

  /** @var  mixed */
  private $status;

  /** @var  mixed */
  private $raw;

  /** @var  mixed */
  private $service;

  /** @var  IDeliveryTariff[] */
  private $tariffs;

  /**
   * @return mixed
   */
  public function getErrors()
  {
    return $this->errors;
  }

  /**
   * @return mixed
   */
  public function getStatus()
  {
    return $this->status;
  }

  /**
   * @param mixed $raw
   * @return $this
   */
  public function setRaw($raw)
  {
    $this->raw = $raw;
    return $this;
  }

  /**
   * @return mixed
   */
  public function getRaw()
  {
    return $this->raw;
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
   */
  public function addTariff(IDeliveryTariff $tariff)
  {
    $this->tariffs[] = $tariff;
  }

  /**
   * @param $message
   */
  public function addError($message)
  {
    $this->errors[] = $message;
  }
}