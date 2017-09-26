<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\catalog\dto;

class ProductParameter
{
  /** @var  integer */
  public $id;

  /** @var  string */
  public $type;

  /** @var  string */
  public $name;

  /** @var  string | array */
  public $value;
}