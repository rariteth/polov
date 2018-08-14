<?php
/**
 * Created by ostashev@shogo.ru (18.07.2018 17:33)
 */

namespace argilla\catalog\yml\entity\assignment;


class Partition
{
  /** @var integer */
  public $id;

  /** @var string */
  public $url;

  /** @var string */
  public $name;

  /** @var string */
  public $marketCategory;

  /** @var integer */
  public $position;

  /** @var boolean */
  public $visible;
}