<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\catalog\dto;

class Section
{
  /** @var  integer */
  public $id;

  /** @var  string */
  public $name;

  /** @var  string */
  public $url;

  /**
   * Section constructor.
   *
   * @param $id
   * @param $name
   * @param $url
   */
  public function __construct($id, $name, $url)
  {
    $this->id = (int)$id;
    $this->name = $name;
    $this->url = $url;
  }
}