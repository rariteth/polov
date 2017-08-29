<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\components\terms;

class OneTerm implements \JsonSerializable
{
  protected $field;

  protected $value;

  public function __construct($field, $value)
  {
    $this->field = $field;
    $this->value = $value;
  }

  public function jsonSerialize()
  {
    return ['term' => [
      $this->field => $this->value
    ]];
  }
}