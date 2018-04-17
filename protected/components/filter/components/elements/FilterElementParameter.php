<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>, Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product.filter
 */
namespace argilla\filter\components\elements;

use argilla\filter\components\elements\items\FilterElementVariant;
use argilla\filter\components\elements\items\FilterElementItem;

use ProductParameterVariant;

class FilterElementParameter extends FilterElementCheckbox
{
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
   * @return FilterElementItem
   */
  protected function createItem($itemId, $amount = 0)
  {
    $item = new FilterElementVariant;
    $item->id = $itemId;
    $item->setParent($this);
    $item->setAmount($amount);

    /*    if( !isset($this->variants[$itemId]) )
    {
      $e = 4;
    }*/

    $variant = $this->variants[$itemId];
    $item->setPopularPosition($variant['position']);
    $item->notice = $variant['notice'];
    $item->setHint($variant['hint']);

    return $item;
  }
}