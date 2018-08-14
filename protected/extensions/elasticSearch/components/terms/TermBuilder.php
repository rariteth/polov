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
  private $filterTypeList;

  public function __construct(array $filterTypeList)
  {
    $this->filterTypeList = $filterTypeList;
  }


  public function buildMustConditionFromArray($array)
  {
    $condition = new MustCondition();
    foreach($array as $field => $values)
    {
      switch($this->getTypeByField($field))
      {
        case 'term':
          $condition->addTerm($field, $values);
          break;

        case 'range':
          $condition->addRange($field, $values);
          break;
      }
    }

    return $condition;
  }

  protected function getTypeByField($field)
  {
    switch(Arr::get($this->filterTypeList, $field))
    {
      case 'radio':
        return 'term';
      break;
      case 'slider':
      case 'range':
        return 'range';
      break;
      default:
        return 'term';
    }
  }
}