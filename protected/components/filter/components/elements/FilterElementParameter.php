<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>, Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product.filter
 */
namespace argilla\filter\components\elements;

use RuntimeException; 
use argilla\filter\components\elements\items\FilterElementItemParameter;
use argilla\filter\components\elements\items\FilterElementItem;

use ProductParameterVariant;

class FilterElementParameter extends FilterElementInput
{
  public $itemClass = \argilla\filter\components\elements\items\FilterElementItemParameter::class;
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
   * @return ProductParameterVariant
   */
  protected function createItem($itemId, $amount = 0)
  {
    if( !isset($this->variants[$itemId]) )
      throw new RuntimeException("Не удалось найти вариант id = {$itemId} фильтр {$this->label} (key {$this->key})");

    $item = new $this->itemClass;
    $item->id = $itemId;
    $item->setParent($this);
    $item->setAmount($amount);

    $variant = $this->variants[$itemId];
    $item->setPopularPosition($variant['position']);
    $item->notice = $variant['notice'];
    $item->setHint($variant['hint']);

    return $item;
  }
}
