<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\catalog\dto;

class Country
{
  /** @var  int */
  public $id;

  /** @var  string */
  public $name;

  /** @var  string */
  public $url;

  /**
   * Country constructor.
   *
   * @param int $id
   * @param string $name
   * @param string $url
   */
  public function __construct($id, $name, $url)
  {
    $this->id = (int) $id;
    $this->name = $name;
    $this->url = $url;
  }
}