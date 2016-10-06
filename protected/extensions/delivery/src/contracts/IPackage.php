<?php

namespace argilla\ext\delivery\contracts;

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
interface IPackage
{
  public function getWeight();

  public function getVolume();

  public function getLength();

  public function getWidth();

  public function getHeight();

  public function getCost();
}