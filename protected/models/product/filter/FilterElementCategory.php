<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */

class FilterElementCategory extends FilterElementCheckbox
{
  /**
   * @var ProductCategory[]
   */
  public $models;

  public function buildItems($items)
  {
    $this->itemLabels = CHtml::listData($this->models, 'id', 'name');
    parent::buildItems($items);

    $fieldName = Arr::reset(ProductCategory::FILTER_SORTED_KEYS);
    if( isset(Yii::app()->controller->currentSection) )
      $fieldName = Arr::get(ProductCategory::FILTER_SORTED_KEYS, Yii::app()->controller->currentSection->id, $fieldName);

    foreach($this->models as $model)
      if( isset($this->items[$model->id]) )
        $this->items[$model->id]->setPopularPosition($model->{$fieldName});
  }
}