<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class FilterElementParameterRadio extends FilterElementUrlParameter
{
  protected function getMergeType()
  {
    return self::MERGE_TYPE_SINGLE;
  }
}