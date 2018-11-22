<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

use argilla\filter\components\elements\items\url\FilterElementItemUrl;

/**
 * Class FilterElementUrl
 * @method FilterElementItemUrl[] getItems()
 */
namespace argilla\filter\components\elements\url;

use argilla\filter\components\elements\FilterElement;

class FilterElementUrl extends FilterElement
{
  protected $alias;

  public $itemClass = \argilla\filter\components\elements\items\url\FilterElementItemUrl::class;

  public function getAlias()
  {
    return $this->alias;
  }

  public function setAlias($alias)
  {
    $this->alias = $alias;
  }

  /**
   * @return string
   */
  protected function getMergeType()
  {
    return self::MERGE_TYPE_SINGLE;
  }
}