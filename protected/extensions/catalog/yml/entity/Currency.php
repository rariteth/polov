<?php
/**
 * Created by ostashev@shogo.ru (18.07.2018 17:28)
 */

namespace argilla\catalog\yml\entity;


class Currency
{
  /** @var integer */
  public $id;

  /** @var string */
  public $name;

  /** @var float */
  public $rate;
}