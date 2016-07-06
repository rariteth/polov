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
 */
class ProductFilterBehavior extends SBehavior
{
  const FILTER_PRICE = 'price';

  const FILTER_COLOR = 'color';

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
      'htmlOptions' => ['class' => ''],
      'itemLabels'  => CHtml::listData(ProductSection::model()->findAll(), 'id', 'name'),
    ));

    $this->filter->addElement(array(
      'id'          => 'collection_id',
      'label'       => 'Тип',
      'type'        => 'checkbox',
      'htmlOptions' => ['class' => 'filter-item'],
      'itemLabels'  => CHtml::listData(ProductCollection::model()->findAll(), 'id', 'name'),
    ));

    $this->filter->addElement(array(
      'id'          => 'category_id',
      'label'       => 'Бренд',
      'type'        => 'checkbox',
      'htmlOptions' => ['class' => 'filter-item'],
      'itemLabels'  => CHtml::listData(ProductCategory::model()->findAll(), 'id', 'name'),
    ));

    $this->filter->addElement(array(
      'id'          => 'year_id',
      'label'       => 'Сезон',
      'type'        => 'checkbox',
      'htmlOptions' => ['class' => 'filter-item'],
      'itemLabels'  => CHtml::listData(ProductYear::model()->findAll(), 'id', 'name'),
    ));

    $this->filter->addElement(array(
      'id'          => 'type_id',
      'label'       => 'Подраздел',
      'type'        => 'checkbox',
      'htmlOptions' => ['class' => 'filter-item'],
      'itemLabels'  => CHtml::listData(ProductType::model()->findAll(), 'id', 'name'),
    ));

    $this->filter->addElement(array(
      'id'          => self::FILTER_PRICE,
      'label'       => 'Цена <span class="nocase">руб.</span>',
      'type'        => 'slider',
      'htmlOptions' => ['class' => ''],
      'borderRange' => 100,
    ));

    $this->filter->addElement(array(
      'id'          => self::FILTER_PRICE,
      'label'       => 'Цена',
      'type'        => 'slider',
      'htmlOptions' => ['class' => ''],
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
          'type'          => 'slider',
          'htmlOptions'   => ['class' => ''],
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
          'notice'      => $parameter->notice,
          'type'        => 'parameter',
          'htmlOptions' => ['class' => 'filter-item'],
          'variants'    => $parameter->variants,
        ));
      }
    }
  }

}