<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\elements\url;

use argilla\filter\components\elements\items\url\FilterElementItemUrlParameter;
use ProductParameterVariant;

class FilterElementUrlParameter extends FilterElementUrl
{
  public $itemClass = 'argilla\\filter\\components\\elements\\items\\url\\FilterElementItemUrlParameter';

  /**
   * @var ProductParameterVariant[]
   */
  protected $variants;

  /**
   * @param ProductParameterVariant[] $variants
   */
  public function setVariants($variants = [])
  {
    $this->variants = [];
    $this->itemLabels = [];

    foreach($variants as $variant)
    {
      $this->variants[$variant['id']] = $variant;
      $this->itemLabels[$variant['id']] = $variant['name'];
    }
  }

  /**
   * @param $itemId
   * @param int $amount
   *
   * @return FilterElementItemUrlParameter
   */
  protected function createItem($itemId, $amount = 0)
  {
    $item = new $this->itemClass;
    $item->id = $itemId;
    $item->setParent($this);
    $item->setAmount($amount);

    $variant = \Arr::get($this->variants, $itemId, []);
    if (!empty($variant))
    {
      $item->setPopularPosition($variant['position']);
      $item->notice = $variant['notice'];
      $item->setHint($variant['hint']);
    }

    return $item;
  }
}