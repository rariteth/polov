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

  const DETAILED_ELEMENTS = 3;

  /**
   * @var Filter
   */
  private $filter;

  /**
   * @param bool $autoSetFilter
   *
   * @return Filter
   */
  public function getFilter($autoSetFilter = true)
  {
    if( is_null($this->filter) && $autoSetFilter )
      $this->setFilter();

    return $this->filter;
  }

  public function setFilter()
  {
    if( !isset($this->filter) )
    {
      $this->filter = new Filter(null, true);
    }

    $this->filter->addElement(array(
      'id'          => 'section_id',
      'label'       => 'Раздел',
      'position'    => 20,
      'itemLabels'  => CHtml::listData(ProductSection::model()->findAll(), 'id', 'name'),
    ));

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

    $this->filter->addElement(array(
      'id'          => 'collection_id',
      'label'       => 'Тип',
      'position'    => 30,
      'type'        => 'checkbox',
      'itemLabels'  => CHtml::listData($collections, 'id', 'name'),
    ));

    $this->filter->addElement(array(
      'id'          => 'category_id',
      'label'       => 'Бренд',
      'position'    => 40,
      'showPopular' => true,
      'type'        => 'category',
      'models'      => ProductCategory::model()->sorted(Arr::get($this->owner->currentSection, 'id'))->findAll(),
    ));

    $this->filter->addElement(array(
      'id'          => 'year_id',
      'label'       => 'Сезон',
      'position'    => 50,
      'type'        => 'checkbox',
      'itemLabels'  => CHtml::listData(ProductYear::model()->findAll(), 'id', 'name'),
    ));

    $this->filter->addElement(array(
      'id'          => self::FILTER_PRICE,
      'label'       => 'Цена руб.',
      'position'    => 10,
      'type'        => 'slider',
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
          'id'            => $parameter->id,
          'label'         => $parameter->name,
          'position'      => $parameter->position,
          'type'          => 'slider',
          'borderRange'   => 1,
          'step'          => 1,
          'roundEndLabel' => false,
        ));
      }
      else
      {
        $this->filter->addElement(array(
          'id'          => $parameter->id,
          'key'         => $parameter->key,
          'label'       => $parameter->name,
          'position'    => $parameter->position,
          'notice'      => $parameter->notice,
          'showPopular' => $parameter->show_popular,
          'type'        => $parameter->key == 'color' ? 'parameterColor' : 'parameter',
          'variants'    => $parameter->variants,
        ));
      }
    }

    $this->filter->sortElements();
  }

}