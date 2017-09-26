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

  /** @var  string */
  public $noticeBrand;

  /** @var  Section */
  public $section;

  /** @var  Type */
  public $type;

  /** @var  Category */
  public $category;

  /** @var  Year */
  public $year;

  /** @var  Country */
  public $country;

  /** @var  Volume */
  public $volume;

  /** @var  null | ProductParameter[] */
  public $parameters;

  public function getVolumeEn()
  {
    return isset($this->volume, $this->volume->name) ? strtr($this->volume->name, ['л' => 'l', 'мл' => 'ml']) : null;
  }
}