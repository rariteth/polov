<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.models.product.filter.components.UrlStateStorage');
Yii::import('frontend.models.product.filter.components.SessionStateStorage');
/**
 * Class ProductFilterBehavior
 * @property Filter $filter
 * @property ProductController $owner
 */
class ProductSelectionBehavior extends SBehavior
{
  protected $selection;

  /**
   * @param bool $autoSetFilter
   * @param null $filerKey
   *
   * @return Filter
   */
  public function getSelection($autoSetFilter = true, $filerKey = null)
  {
    if( is_null($this->selection) && $autoSetFilter )
      $this->setSelection($filerKey);

    return $this->selection;
  }

  public function setSelection($filerKey = null)
  {
    if( !isset($this->selection) )
    {
      $stateStorage = new SessionStateStorage();
      $this->selection = new Filter($filerKey, $stateStorage);
    }

    $type = new FilterElementRadio();
    $type->id = 'type_id';
    $type->label = 'Цвет';
    $type->position = 100;
    $type->setItemLabels(CHtml::listData(ProductType::model()->findAll(), 'id', 'name'));
    $this->selection->addElement($type);

    $price = new FilterElementRangeSingle();
    $price->id = ProductFilterBehavior::FILTER_PRICE;
    $price->label = 'Цена руб.';
    $price->position = 200;
    $price->setRanges([
      [0, 499],
      [500, 999],
      [1000, 1499],
      [1500, 1999],
      [2000, 2999],
      [3000, 4999],
      [5000, 9999],
      [10000, FilterElementUrlRange::MAX_RANGE],
    ]);
    $this->selection->addElement($price);

    $criteria = new CDbCriteria();
    $criteria->compare('t.selection', 1);
    $criteria->compare('t.key', WineHelper::SUGAR_PARAMETER_KEY);
    $parameters = ProductParameterName::model()->search($criteria);

    foreach($parameters as $parameter)
    {
      $parameterFilter = new FilterElementParameterRadio();
      $parameterFilter->id = $parameter->id;
      $parameterFilter->key = $parameter->key;
      $parameterFilter->label = $parameter->name;
      $parameterFilter->position = $parameter->selection_position;
      $parameterFilter->variants = $parameter->variants;
      $parameterFilter->notice = $parameter->notice;

      $this->selection->addElement($parameterFilter);
    }

    $this->selection->sortElements();
  }
}