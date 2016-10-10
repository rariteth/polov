<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\contracts;

interface IDeliveryResponse
{
  /**
   * @return mixed
   */
  public function getRaw();

  /**
   * @param $rawData
   * @return mixed
   */
  public function setRaw($rawData);


  /**
   * @return mixed
   */
  public function getErrors();

  /**
   * @param $id
   * @param $message
   *
   * @return mixed
   */
  public function addError($id, $message);

  /**
   * @param $property
   * @param $value
   * @return IDeliveryResponse
   */
  public function set($property, $value);

  /**
   * @param $property
   * @return mixed
   */
  public function get($property);

  /**
   * @return bool
   */
  public function hasErrors();
}