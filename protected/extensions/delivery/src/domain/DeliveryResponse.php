<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\domain;

use argilla\ext\delivery\contracts\IDeliveryResponse;

class DeliveryResponse implements IDeliveryResponse
{
  /** @var  mixed */
  private $raw;

  /** @var  mixed */
  private $errors;

  /** @var  array */
  private $data;

  /**
   * @param $message
   */
  public function addError($id, $message)
  {
    $this->errors[] = $message;
  }

  /**
   * @return mixed
   */
  public function getErrors()
  {
    return $this->errors;
  }

  /**
   * @return bool
   */
  public function hasErrors()
  {
    return !empty($this->errors);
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
   * @param $property
   * @param $value
   * @return $this
   */
  public function set($property, $value)
  {
    $this->data[$property] = $value;
    return $this;
  }

  /**
   * @param $property
   * @return bool
   */
  public function get($property)
  {
    return isset($this->data[$property]) ? $this->data[$property] : false;
  }
}