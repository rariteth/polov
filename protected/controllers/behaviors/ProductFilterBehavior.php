<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class ProductFilterBehavior
 * @property Filter $filter
 * @property ProductController $owner
 */
class ProductFilterBehavior extends SBehavior
{
  const FILTER_PRICE = 'price';

  const FILTER_COLOR = 'color';

  const DETAILED_ELEMENTS = 0;

  const SELECTION_FILTER_KEY = 'selection';

  /**
   * @var Filter
   */
  private $filter;

  protected $selection;

  /**
   * @param bool $autoSetFilter
   *
   * @return Filter
   */
  public function getFilter($autoSetFilter = true, $filerKey = null)
  {
    if( is_null($this->filter) && $autoSetFilter )
      $this->setFilter($filerKey);

    return $this->filter;
  }

  /**
   * @return Filter
   */
  public function getSelection()
  {
    if( is_null($this->selection) )
      $this->setSelection();

    return $this->selection;
  }

  public function setFilter($filerKey = null)
  {
    if( !isset($this->filter) )
    {
      $this->filter = new Filter($filerKey, true);
    }

    if( $filerKey == self::SELECTION_FILTER_KEY )
    {
      $type = new FilterElementCheckbox();
      $type->id = 'type_id';
      $type->label = 'Тип';
      $type->position = 30;
      $type->itemLabels = CHtml::listData(ProductType::model()->findAll(), 'id', 'name');
      $type->notice = $this->owner->textBlock('filter_type_hint');
      $this->filter->addElement($type);

      $collection = new FilterElementCheckbox();
      $collection->id = 'collection_id';
      $collection->label = 'Подтип';
      $collection->position = 35;
      $collection->itemLabels = CHtml::listData($this->getCollectionList($this->filter), 'id', 'name');
      $this->filter->addElementDependent($collection, 'type_id');

      $discount = new FilterElementCheckbox();
      $discount->id = 'price_old';
      $discount->label = 'Скидка';
      $discount->position = 80000;
      $discount->showOne = true;
      $discount->itemLabels = ['1' => 'Да'];
      $this->filter->addElement($discount);

      $gift = new FilterElementCheckbox();
      $gift->id = 'gift';
      $gift->label = 'Подарок';
      $gift->position = 90000;
      $gift->showOne = true;
      $gift->itemLabels = ['1' => 'Да'];
      $this->filter->addElement($gift);
    }
    else
    {
      $collectionElement = new FilterElementCheckbox();
      $collectionElement->id = 'collection_id';
      $collectionElement->label = 'Тип';
      $collectionElement->position = 30;
      $collectionElement->itemLabels = CHtml::listData($this->getCollectionList($this->filter), 'id', 'name');
      $collectionElement->notice = Arr::get($this->owner->currentType, 'filter_notice');
      $this->filter->addElement($collectionElement);
    }

    $categoryElement = new FilterElementCategory();
    $categoryElement->id = 'category_id';
    $categoryElement->label = 'Бренд';
    $categoryElement->position = 40;
    $categoryElement->setShowPopular(true);
    $categoryElement->models = ProductCategory::model()->sorted(Arr::get($this->owner->currentSection, 'id'))->findAll();
    $this->filter->addElement($categoryElement);

    $year = new FilterElementCheckbox();
    $year->id = 'year_id';
    $year->label = 'Сезон';
    $year->position = 50;
    $year->itemLabels = CHtml::listData(ProductYear::model()->findAll(), 'id', 'name');
    $this->filter->addElement($year);

    $price = new FilterElementSlider();
    $price->id = self::FILTER_PRICE;
    $price->label = 'Цена руб.';
    $price->position = 10;
    $price->borderRange = 100;
    $this->filter->addElement($price);

    $criteria = new CDbCriteria();
    $criteria->compare('t.selection', 1);
    $parameters = ProductParameterName::model()->search($criteria);

    foreach($parameters as $parameter)
    {
      if( $parameter->type == 'slider' )
      {
        $slider = new FilterElementSlider();
        $slider->id = $parameter->id;
        $slider->label = $parameter->name;
        $slider->position = $parameter->selection_position;
        $slider->notice = $parameter->notice;
        $slider->borderRange = 1;
        $slider->step = 1;
        $slider->roundEndLabel = false;

        $this->filter->addElement($slider);
      }
      else
      {
        if( $parameter->key == 'color' )
          $parameterFilter = new FilterElementParameterColor();
        else
          $parameterFilter = new FilterElementParameter();

        $parameterFilter->id = $parameter->id;
        $parameterFilter->key = $parameter->key;
        $parameterFilter->label = $parameter->id == ProductOfferParam::SIZE_UNIVERSAL_BIKES_OFFER ? 'Размер' : $parameter->name;
        $parameterFilter->position = $parameter->selection_position;
        $parameterFilter->notice = $parameter->notice;
        $parameterFilter->setShowPopular($parameter->show_popular);
        $parameterFilter->variants = $parameter->variants;

        $this->filter->addElement($parameterFilter);
      }
    }

    $dump = new FilterElementRadio();
    $dump->id = 'dump';
    $dump->label = 'Наличие товаров';
    $dump->position = 99999;
    $dump->showOne = true;
    $dump->itemLabels = ['1' => 'Товары в наличии', 'all' => 'Все товары'];
    $dump->setDefault('1');
    $this->filter->addElement($dump);

    $this->filter->sortElements();
  }

  protected function setSelection()
  {
    if( !isset($this->selection) )
    {
      $this->selection = new Filter(self::SELECTION_FILTER_KEY, true);
    }

    $type = new FilterElementSelect();
    $type->id = 'type_id';
    $type->label = 'Тип';
    $type->position = 30;
    $type->setShowPopular(true);
    $type->itemLabels = CHtml::listData(ProductType::model()->findAll(), 'id', 'name');
    $this->selection->addElement($type);

    $category = new FilterElementCategory();
    $category->id = 'category_id';
    $category->label = 'Бренд';
    $category->position = 40;
    $category->setShowPopular(true);
    $category->models = ProductCategory::model()->resetScope()->visible()->byName()->findAll();
    $this->selection->addElement($category);

    $price = new FilterElementSlider();
    $price->id = self::FILTER_PRICE;
    $price->label = 'Цена руб.';
    $price->position = 10;
    $price->borderRange = 100;
    $this->selection->addElement($price);

    $discount = new FilterElementCheckbox();
    $discount->id = 'price_old';
    $discount->label = 'Скидка';
    $discount->position = 50;
    $discount->showOne = true;
    $discount->itemLabels = ['1' => 'Да'];
    $this->selection->addElement($discount);

    $gift = new FilterElementCheckbox();
    $gift->id = 'gift';
    $gift->label = 'Подарок';
    $gift->position = 60;
    $gift->showOne = true;
    $gift->itemLabels = ['1' => 'Да'];
    $this->selection->addElement($gift);

    $dump = new FilterElementRadio();
    $dump->id = 'dump';
    $dump->label = 'Наличие товаров';
    $dump->position = 99999;
    $dump->showOne = true;
    $dump->itemLabels = ['1' => 'Товары в наличии', 'all' => 'Все товары'];
    $dump->setDefault('1');
    $dump->htmlOptions = ['style' => 'display: none;'];
    $this->selection->addElement($dump);

    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', array(ProductParameterName::SEX_ID, ProductOfferParam::SIZE_UNIVERSAL_BIKES_OFFER));

    $parameters = ProductParameterName::model()->search($criteria);

    foreach($parameters as $parameter)
    {
      $parameterFilter = new FilterElementParameter();
      $parameterFilter->id = $parameter->id;
      $parameterFilter->key = $parameter->key;
      $parameterFilter->label = $parameter->id == ProductOfferParam::SIZE_UNIVERSAL_BIKES_OFFER ? 'Размер' : $parameter->name;
      $parameterFilter->position = $parameter->selection_position;
      $parameterFilter->notice = $parameter->notice;
      $parameterFilter->setShowPopular($parameter->show_popular);
      $parameterFilter->variants = $parameter->variants;
      $this->selection->addElement($parameterFilter);
    }
  }

  private function getCollectionList(Filter $filter)
  {
    if( !empty($this->owner->currentType) )
    {
      $collectionCriteria = new CDbCriteria();
      $collectionCriteria->compare('a.type_id', $this->owner->currentType->id);
      $collections = ProductAssignment::model()->getModels('ProductCollection', $collectionCriteria);
    }
    else if( $filter->getState()->isSelected('type_id') )
    {
      $selected = $filter->getState()->offsetGet('type_id');

      $collectionCriteria = new CDbCriteria();
      $collectionCriteria->addInCondition('a.type_id', $selected);
      $collections = ProductAssignment::model()->getModels('ProductCollection', $collectionCriteria);
    }
    else
    {
      $collections = ProductCollection::model()->findAll();
    }

    return $collections;
  }
}