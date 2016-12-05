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
      $type->notice = Arr::get($this->owner->currentType, 'filter_notice');
      $this->filter->addElement($type);

      $collection = new FilterElementCheckbox();
      $collection->id = 'collection_id';
      $collection->label = 'Подтип';
      $collection->position = 35;
      $collection->itemLabels = CHtml::listData(ProductCollection::model()->findAll(), 'id', 'name');
      $this->filter->addElementDependent($collection, 'type_id');

      $this->filter->createElement(array(
        'id' => 'price_old',
        'label' => 'Скидка',
        'position' => 200,
        'type' => 'checkbox',
        'showOne' => true,
        'itemLabels' => array('1' => 'Да'),
      ));

      $this->filter->createElement(array(
        'id' => 'gift',
        'label' => 'Подарок',
        'position' => 20,
        'type' => 'checkbox',
        'showOne' => true,
        'itemLabels' => array('1' => 'Да'),
      ));
    }
    else
    {
      if( !empty($this->owner->currentType) )
      {
        $collectionCriteria = new CDbCriteria();
        $collectionCriteria->compare('a.type_id', $this->owner->currentType->id);
        $collections = ProductAssignment::model()->getModels('ProductCollection', $collectionCriteria);
      }
      else
      {
        $collections = ProductCollection::model()->findAll();
      }

      $this->filter->createElement(array(
        'id' => 'collection_id',
        'label' => 'Тип',
        'position' => 30,
        'type' => 'checkbox',
        'itemLabels' => CHtml::listData($collections, 'id', 'name'),
        'notice' => Arr::get($this->owner->currentType, 'filter_notice'),
      ));
    }

    $this->filter->createElement(array(
      'id' => 'category_id',
      'label' => 'Бренд',
      'position' => 40,
      'showPopular' => true,
      'type' => 'category',
      'models' => ProductCategory::model()->sorted(Arr::get($this->owner->currentSection, 'id'))->findAll(),
    ));

    $this->filter->createElement(array(
      'id' => 'year_id',
      'label' => 'Сезон',
      'position' => 50,
      'type' => 'checkbox',
      'itemLabels' => CHtml::listData(ProductYear::model()->findAll(), 'id', 'name'),
    ));

    $this->filter->createElement(array(
      'id' => self::FILTER_PRICE,
      'label' => 'Цена руб.',
      'position' => 10,
      'type' => 'slider',
      'borderRange' => 100,
    ));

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
        $parameterFilter->label = $parameter->id == ProductParameterName::OFFER_SIZE_ID ? 'Размер' : $parameter->name;
        $parameterFilter->position = $parameter->selection_position;
        $parameterFilter->notice = $parameter->notice;
        $parameterFilter->showPopular = $parameter->show_popular;
        $parameterFilter->variants = $parameter->variants;

        $this->filter->addElement($parameterFilter);
      }
    }

    $this->filter->createElement(array(
      'id' => 'dump',
      'label' => 'В наличии',
      'position' => 190,
      'showOne' => true,
      'itemLabels' => [0 => 'Нет', 1 => 'Есть'],
    ));

    $this->filter->sortElements();
  }

  protected function setSelection()
  {
    if( !isset($this->selection) )
    {
      $this->selection = new Filter(self::SELECTION_FILTER_KEY, true);
    }

    $this->selection->createElement(array(
      'id' => 'type_id',
      'label' => 'Тип',
      'position' => 30,
      'type' => 'select',
      'itemLabels' => CHtml::listData(ProductType::model()->findAll(), 'id', 'name'),
    ));

    $this->selection->createElement(array(
      'id' => 'category_id',
      'label' => 'Бренд',
      'position' => 40,
      'showPopular' => true,
      'type' => 'category',
      'models' => ProductCategory::model()->resetScope()->visible()->byName()->findAll(),
    ));

    $this->selection->createElement(array(
      'id' => self::FILTER_PRICE,
      'label' => 'Цена руб.',
      'position' => 10,
      'type' => 'slider',
      'borderRange' => 100,
    ));

    $this->selection->createElement(array(
      'id' => 'price_old',
      'label' => 'Скидка',
      'position' => 50,
      'type' => 'checkbox',
      'showOne' => true,
      'itemLabels' => array('1' => 'Да'),
    ));

    $this->selection->createElement(array(
      'id' => 'gift',
      'label' => 'Подарок',
      'position' => 60,
      'type' => 'checkbox',
      'showOne' => true,
      'itemLabels' => array('1' => 'Да'),
    ));

    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', array(ProductParameterName::SEX_ID, ProductParameterName::OFFER_SIZE_ID));

    $parameters = ProductParameterName::model()->search($criteria);

    foreach($parameters as $parameter)
    {
      $this->selection->createElement(array(
        'id' => $parameter->id,
        'key' => $parameter->key,
        'label' => $parameter->id == ProductParameterName::OFFER_SIZE_ID ? 'Размер' : $parameter->name,
        'position' => $parameter->selection_position,
        'notice' => $parameter->notice,
        'showPopular' => $parameter->show_popular,
        'type' => 'parameter',
        'variants' => $parameter->variants,
      ));
    }
  }
}