<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\elements\url;

use argilla\filter\components\elements\FilterElementRange;

class FilterElementUrlRange extends FilterElementRange
{
  public $itemClass = 'argilla\\filter\\components\\elements\\items\\url\FilterElementItemUrl';

  /**
   * @return string
   */
  protected function getMergeType()
  {
    return self::MERGE_TYPE_SINGLE;
  }
}