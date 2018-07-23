<?php
/**
 * Created by ostashev@shogo.ru (18.07.2018 17:35)
 */

namespace argilla\catalog\yml\entity\assignment;


class Collection
{
  /** @var integer */
  public $id;

  /** @var string */
  public $url;

  /** @var string */
  public $name;

  /** @var integer */
  public $position;

  /** @var boolean */
  public $visible;
}