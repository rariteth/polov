<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\components;

use argilla\elasticSearch\components\terms\EmptyTerm;
use argilla\elasticSearch\components\terms\OneTerm;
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
      new EmptyTerm();
       //return $this->createMultiTerm($field);
    }

    return new EmptyTerm();
  }


  protected function createOneTerm($field)
  {
    $value = Arr::get($this->stateArray, $field);

    return new OneTerm($field, key($value));
  }

  protected function createMultiTerm($field)
  {
/*    foreach($stateArray as $field => $values)
    {
      if( count($values) > 1)
      {
        foreach($values as $value)
        {

        }
      }
      else
      {

      }
    }*/

    return [];
  }
}