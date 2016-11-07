<?php

namespace argilla\ext\order\interfaces;

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
interface IPayment
{
  /**
   * @return IPaymentType
   */
  public function getType();

  public function getSystem();

  public function getStatus();
}
