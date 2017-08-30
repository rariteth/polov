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

  public function setState($stateArray)
  {
    $this->stateArray = $stateArray;
  }

  public function buildFrom($field)
  {
    if( count($this->stateArray) === 1)
    {
      return $this->createOneTerm($field);
    }
    else if( count($this->stateArray) > 1)
    {
       return $this->createMultiTerm($field);
    }

    return new EmptyTerm();
  }


  protected function createOneTerm($field)
  {
    if( $value = Arr::get($this->stateArray, $field) )
    {
      return new EmptyTerm();
    }
    else
    {
      return new OneTerm(key($this->stateArray), Arr::reset(Arr::reset($this->stateArray)));
    }
  }

  protected function createMultiTerm($filterField)
  {
    $term = new MustTerm();
    foreach($this->stateArray as $field => $values)
    {
      if( $filterField == $field )
        continue;

      $term->add($field, $values);
    }

    return $term;
  }
}