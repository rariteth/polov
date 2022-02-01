<?php
/**
 * Created by ostashev@shogo.ru (18.07.2018 17:34)
 */

namespace argilla\catalog\yml\entity\assignment;


class Category
{
  /** @var integer */
  public $id;

  /** @var string */
  public $url;

  /** @var string */
  public $name;
  
  /** @var string */
  public $country;

  /** @var integer */
  public $position;

  /** @var boolean */
  public $visible;
}