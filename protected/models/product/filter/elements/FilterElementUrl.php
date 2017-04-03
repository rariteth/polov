<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class FilterElementUrl
 * @method FilterElementItemUrl[] getItems()
 */
class FilterElementUrl extends FilterElement
{
  public $itemClass = 'FilterElementItemUrl';

  /**
   * @return string
   */
  protected function getMergeType()
  {
    return self::MERGE_TYPE_SINGLE;
  }
}