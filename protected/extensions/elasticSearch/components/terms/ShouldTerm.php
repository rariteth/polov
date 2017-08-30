<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\components\terms;

class ShouldTerm implements \JsonSerializable
{
  private $field;

  private $valueList;

  public function __construct($field, $valueList)
  {
    $this->field = $field;
    $this->valueList = $valueList;
  }

  public function jsonSerialize()
  {
    if( count($this->valueList) == 1 )
      return new OneTerm($this->field , reset($this->valueList));

    $result = [];
    foreach($this->valueList as  $value)
    {
      $result['bool']['should'][] = new OneTerm($this->field, $value);
    }

    return $result;
  }
}