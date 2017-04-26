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

  public function setFilter($filerKey = null)
  {
    if( !isset($this->filter) )
    {
      $this->filter = new Filter($filerKey, new UrlStateStorage());
    }

    $type = new FilterElementUrl();
    $type->id = 'type_id';
    $type->label = 'Тип';
    $type->position = 10;
    $type->setItemLabels(CHtml::listData(ProductType::model()->findAll(), 'id', 'name'));
    $this->filter->addElement($type);
    /*
        $discount = new FilterElementCheckbox();
        $discount->id = 'price_old';
        $discount->label = 'Скидка';
        $discount->position = 80000;
        $discount->showOne = true;
        $discount->itemLabels = ['1' => 'Да'];
        $this->filter->addElement($discount);*/

    /*    $categoryElement = new FilterElementUrl();
        $categoryElement->id = 'category_id';
        $categoryElement->label = 'Производитель';
        $categoryElement->position = 20;
        $categoryElement->setShowPopular(true);
        $categoryElement->setItemLabels(CHtml::listData(ProductCategory::model()->findAll(), 'id', 'name'));
        $this->filter->addElement($categoryElement);*/

    $price = new FilterElementUrlRange();
    $price->id = self::FILTER_PRICE;
    $price->label = 'Цена руб.';
    $price->position = 10;
    $price->setRanges([
      [0, 499],
      [500, 999],
      [1000, 1499],
      [1500, 2999],
      [3000, 4999],
      [5000, 14999],
      [15000, FilterElementUrlRange::MAX_RANGE],
    ]);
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
        $slider->borderRange = 1;
        $slider->step = 1;
        $slider->roundEndLabel = false;

        $this->filter->addElement($slider);
      }
      else
      {
        if( $parameter->key == 'color' )
          $parameterFilter = new FilterElementUrlColor();
        else
          $parameterFilter = new FilterElementUrlParameter();

        $parameterFilter->id = $parameter->id;
        $parameterFilter->key = $parameter->key;
        $parameterFilter->label = $parameter->name;
        $parameterFilter->position = $parameter->selection_position;
        $parameterFilter->setItemLabels($parameter->variants);
        $parameterFilter->setShowPopular($parameter->show_popular);

        $this->filter->addElement($parameterFilter);
      }
    }

    /*    $dump = new FilterElementRadio();
        $dump->id = 'dump';
        $dump->label = 'Наличие товаров';
        $dump->position = 99999;
        $dump->showOne = true;
        $dump->itemLabels = ['1' => 'Товары в наличии', 'all' => 'Все товары'];
        $dump->setDefault('1');
        $this->filter->addElement($dump);*/

    $this->filter->sortElements();
  }
}