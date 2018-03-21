<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\elements;

class FilterElementParameterRadio extends FilterElementParameter
{
  protected function getMergeType()
  {
    return self::MERGE_TYPE_SINGLE;
  }
}