<?php

namespace argilla\ext\order\interfaces;

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
interface IPaymentType
{
  /**
   * @return integer
   */
  public function getId();

  /**
   * @return string
   */
  public function getName();
}
