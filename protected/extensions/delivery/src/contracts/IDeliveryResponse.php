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
  public function getErrors();

  /**
   * @return mixed
   */
  public function getStatus();

  /**
   * @return mixed
   */
  public function getRaw();

  /**
   * @return IDeliveryTariff[]
   */
  public function getTariffs();
}