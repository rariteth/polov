<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\components\terms;

class MustCondition implements \JsonSerializable
{
  private $conditionList;

  public function addTerm($field, $valueList)
  {
    $this->conditionList['bool']['must'][] = new ShouldTerm($field, $valueList);
  }

  public function addTerms($field, array $valueList)
  {
    $this->conditionList['bool']['must'][] = [
      'terms' => [$field => $valueList]
    ];
  }

  public function addRange($field, $valueList)
  {
    list($gte, $lte) = explode('-', reset($valueList));
    $gte = floatval($gte);
    $lte = floatval($lte);

/*    if( $gte > 0 )
      $gte += 1;

    $lte += 1;*/

    $this->conditionList['bool']['must'][] = [
      'range' => [
        $field => ['gte' => $gte, 'lte' => $lte]
      ]
    ];
  }

  public function jsonSerialize()
  {
    if( empty($this->conditionList) )
      return new EmptyTerm();

    return $this->conditionList;
  }
}