<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\components\terms;

use Arr;

class TermBuilder
{
  private $stateArray;

  private $facetTypeList;

  public function setFacetTypeList($facetTypeList)
  {
    $this->facetTypeList = $facetTypeList;
  }

  public function setState($stateArray)
  {
    $this->stateArray = $stateArray;
  }

  public function buildFrom($filterField)
  {
    $condition = new MustCondition();
    foreach($this->stateArray as $field => $values)
    {
      if( $filterField == $field )
        continue;

      switch($this->getTypeByField($field))
      {
        case 'term':
          $condition->addTerm($field, $values);
        break;

        case 'range';
          $condition->addRange($field, $values);
        break;
      }
    }

    return $condition;
  }

  protected function getTypeByField($field)
  {
    if( $field === 'price' )
      return 'range';

    return 'term';
  }
}