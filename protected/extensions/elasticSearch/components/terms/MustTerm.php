<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\components\terms;

class MustTerm implements \JsonSerializable
{
  private $conditionList;

  public function add($field, $valueList)
  {
    $this->conditionList[$field] = $valueList;
  }

  public function jsonSerialize()
  {
    if( empty($this->conditionList) )
      return new EmptyTerm();

    $result = [];
    foreach($this->conditionList as $field => $valueList)
    {
      $result['bool']['must'][] = new ShouldTerm($field, $valueList);
    }

    return $result;
  }
}