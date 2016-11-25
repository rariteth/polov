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

    $this->filter->addElement(array(
      'id' => 'section_id',
      'label' => 'Раздел',
      'position' => 20,
      'itemLabels' => CHtml::listData(ProductSection::model()->findAll(), 'id', 'name'),
    ));

    if( !empty($this->owner->currentType) )
    {
      $collectionCriteria = new CDbCriteria();
      $collectionCriteria->compare('a.type_id', $this->owner->currentType->id);
      $collections = ProductAssignment::model()->getModels('ProductCollection', $collectionCriteria);
      $collectionLabels = CHtml::listData($collections, 'id', 'name');
    }
    else
    {
      $collections = ProductCollection::model()->with('type')->findAll(['order' => 'type.position ASC, t.position ASC']);
      $collectionLabels = CHtml::listData($collections, 'id', function($collection) {
        return isset($collection->type->name) ? $collection->type->name . ': ' . $collection->name : $collection->name;
      });
    }

    $this->filter->addElement(array(
      'id' => 'collection_id',
      'label' => 'Тип',
      'position' => 30,
      'type' => 'checkbox',
      'itemLabels' => $collectionLabels,
      'notice' => Arr::get($this->owner->currentType, 'filter_notice'),
    ));

    $this->filter->addElement(array(
      'id' => 'category_id',
      'label' => 'Бренд',
      'position' => 40,
      'showPopular' => true,
      'type' => 'category',
      'models' => ProductCategory::model()->sorted(Arr::get($this->owner->currentSection, 'id'))->findAll(),
    ));

    $this->filter->addElement(array(
      'id' => 'year_id',
      'label' => 'Сезон',
      'position' => 50,
      'type' => 'checkbox',
      'itemLabels' => CHtml::listData(ProductYear::model()->findAll(), 'id', 'name'),
    ));

    $this->filter->addElement(array(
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
        $this->filter->addElement(array(
          'id' => $parameter->id,
          'label' => $parameter->name,
          'position' => $parameter->position,
          'notice' => $parameter->notice,
          'type' => 'slider',
          'borderRange' => 1,
          'step' => 1,
          'roundEndLabel' => false,
        ));
      }
      else
      {
        $this->filter->addElement(array(
          'id' => $parameter->id,
          'key' => $parameter->key,
          'label' => $parameter->id == ProductParameterName::OFFER_SIZE_ID ? 'Размер' : $parameter->name,
          'position' => $parameter->position,
          'notice' => $parameter->notice,
          'showPopular' => $parameter->show_popular,
          'type' => $parameter->key == 'color' ? 'parameterColor' : 'parameter',
          'variants' => $parameter->variants,
        ));
      }
    }

    $this->filter->addElement(array(
      'id' => 'dump',
      'label' => 'В наличии',
      'position' => 190,
      'showOne' => true,
      'itemLabels' => [0 => 'Нет', 1 => 'Есть'],
    ));

    if( $this->owner->action->id == 'selection' )
    {
      $this->filter->addElement(array(
        'id' => 'price_old',
        'label' => 'Скидка',
        'position' => 200,
        'type' => 'checkbox',
        'showOne' => true,
        'itemLabels' => array('1' => 'Да'),
      ));

      $this->filter->addElement(array(
        'id' => 'gift',
        'label' => 'Подарок',
        'position' => 20,
        'type' => 'checkbox',
        'showOne' => true,
        'itemLabels' => array('1' => 'Да'),
      ));
    }

    $this->filter->sortElements();
  }

  protected function setSelection()
  {
    if( !isset($this->selection) )
    {
      $this->selection = new Filter(self::SELECTION_FILTER_KEY, true);
    }

    $collections = ProductCollection::model()->with('type')->findAll(['order' => 'type.position ASC, t.position ASC']);
    $collectionLabels = CHtml::listData($collections, 'id', function($collection) {
      return isset($collection->type->name) ? $collection->type->name . ': '. $collection->name : $collection->name;
    });

    $this->selection->addElement(array(
      'id' => 'collection_id',
      'label' => 'Тип',
      'position' => 30,
      'type' => 'select',
      'itemLabels' => $collectionLabels,
    ));

    $this->selection->addElement(array(
      'id' => 'category_id',
      'label' => 'Бренд',
      'position' => 40,
      'showPopular' => true,
      'type' => 'category',
      'models' => ProductCategory::model()->resetScope()->visible()->byName()->findAll(),
    ));

    $this->selection->addElement(array(
      'id' => self::FILTER_PRICE,
      'label' => 'Цена руб.',
      'position' => 10,
      'type' => 'slider',
      'borderRange' => 100,
    ));

    $this->selection->addElement(array(
      'id' => 'price_old',
      'label' => 'Скидка',
      'position' => 50,
      'type' => 'checkbox',
      'showOne' => true,
      'itemLabels' => array('1' => 'Да'),
    ));

    $this->selection->addElement(array(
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
      $this->selection->addElement(array(
        'id' => $parameter->id,
        'key' => $parameter->key,
        'label' => $parameter->id == ProductParameterName::OFFER_SIZE_ID ? 'Размер' : $parameter->name,
        'position' => $parameter->position,
        'notice' => $parameter->notice,
        'showPopular' => $parameter->show_popular,
        'type' => 'parameter',
        'variants' => $parameter->variants,
      ));
    }
  }
}