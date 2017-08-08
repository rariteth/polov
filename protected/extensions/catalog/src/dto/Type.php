<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\catalog\dto;

class Type
{
  /** @var int  */
  public $id;

  /** @var  string */
  public $name;

  /** @var  string */
  public $url;

  /**
   * Type constructor.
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