<?php

namespace argilla\ext\order\interfaces;

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
interface IPayment
{
  public function getId();

  public function getTypeId();

  public function getName();

  public function getSystem();

  public function getStatus();

  public function setTypeId($typeId);

  public function setName($name);

  public function setSystem($system);

  public function setStatus($status);

  public function isEmpty();
}
