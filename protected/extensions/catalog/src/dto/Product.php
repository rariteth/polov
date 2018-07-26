<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\catalog\dto;

class Product
{
  public $id;

  public $syncId;

  public $articul;

  public $price;

  public $priceRaw;

  /** @var  int */
  public $position;

  /** @var  int */
  public $visible;

  /** @var  int */
  public $dump;

  /** @var  string */
  public $url;

  /** @var  string */
  public $name;

  /** @var  string */
  public $nameAlternative;

  /** @var  string */
  public $notice;

  /** @var  string */
  public $content;

  /** @var  int */
  public $currencyId;

  /** @var  int */
  public $unit;

  /** @var  float */
  public $width;

  /** @var  int */
  public $widthUnit;

  /** @var  float */
  public $rapport;

  /** @var  int */
  public $rapportUnit;

  /** @var  float */
  public $length;

  /**
   * @var  int
   */
  public $lengthUnit;
}