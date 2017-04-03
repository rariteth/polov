<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class FilterElementUrlParameter extends FilterElementUrl
{
  public $itemClass = 'FilterElementItemUrlParameter';

  /**
   * @var ProductParameterVariant[]
   */
  public $variants;

  public function setItemLabels($variants = [])
  {
    $this->variants = $variants;
    $this->itemLabels = CHtml::listData($this->variants, 'id', 'name');
  }

  public function buildItems($items)
  {
    parent::buildItems($items);

    foreach($this->variants as $variant)
    {
      if( isset($this->items[$variant->id]) )
      {
        $this->items[$variant->id]->notice = $variant->notice;
        $this->items[$variant->id]->setPopularPosition($variant->position);
        $this->items[$variant->id]->setHint($variant->hint);
      }
    }
  }
}