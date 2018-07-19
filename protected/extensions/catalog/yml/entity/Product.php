<?php
/**
 * Created by ostashev@shogo.ru (18.07.2018 16:28)
 */

namespace argilla\catalog\yml\entity;


use argilla\catalog\yml\entity\assignment\Assignments;

class Product
{
  /** @var int */
  public $id;

  /** @var string */
  public $syncId;

  /** @var string */
  public $articul;

  /** @var string */
  public $url;

  /** @var string */
  public $name;

  /** @var  string */
  public $nameAlternative;

  /** @var  string */
  public $notice;

  /** @var  string */
  public $content;

  /** @var integer */
  public $position;

  /** @var boolean */
  public $visible;

  /** @var integer */
  public $dump;


  /** @var Price */
  public $price;

  /** @var Currency */
  public $priceOld;

  /** @var Assignments */
  public $assignments;


  public function isAvailable()
  {
    return $this->visible === true && $this->dump === 1;
  }
}