<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\elements\url;

use argilla\filter\components\elements\items\url\FilterElementItemUrlColor;

/**
 * Class FilterElementUrlColor
 * @method FilterElementItemUrlColor[] getItems()
 * @property FilterElementItemUrlColor[] $items
 */
class FilterElementUrlColor extends FilterElementUrlParameter
{
  public $itemClass = 'argilla\\filter\\components\\elements\\items\\url\\FilterElementItemUrlColor';
}