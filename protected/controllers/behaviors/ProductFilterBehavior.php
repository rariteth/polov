<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.models.product.filter.components.UrlStateStorage');
/**
 * Class ProductFilterBehavior
 * @property Filter $filter
 * @property ProductController $owner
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
   * @param null $filerKey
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
      $stateStorage = new UrlStateStorage();
      $this->filter = new Filter($filerKey, $stateStorage);
    }

    $type = new FilterElementUrl();
    $type->id = 'type_id';
    $type->label = 'Цвет';
    $type->position = 100;
    $type->setItemLabels(CHtml::listData(ProductType::model()->findAll(), 'id', 'name'));
    $this->filter->addElement($type);

    $price = new FilterElementUrlRange();
    $price->id = self::FILTER_PRICE;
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
    $this->filter->addElement($price);

    $price = new FilterElementSlider();
    $price->id = 'price_slider';
    $price->label = 'Цена руб.';
    $price->position = 200;
    $this->filter->addElement($price);

    $countryElement = new FilterElementUrl();
    $countryElement->id = 'country_id';
    $countryElement->label = 'Страна';
    $countryElement->position = 300;
    $countryElement->setShowPopular(true);
    $countryElement->setItemLabels(ProductCountry::listData());
    $countryElement->setSortingType(FilterElement::SORT_BY_POSITION);
    $this->filter->addElement($countryElement);

    $regionElement = new FilterElementUrl();
    $regionElement->id = 'region_id';
    $regionElement->label = 'Регион';
    $regionElement->position = 301;
    $regionElement->setShowPopular(true);
    $regionElement->setItemLabels(ProductRegion::listData());
    $this->filter->addElementDependent($regionElement, 'country_id');

    $districtElement = new FilterElementUrl();
    $districtElement->id = 'district_id';
    $districtElement->label = 'Район';
    $districtElement->position = 302;
    $districtElement->setShowPopular(true);
    $districtElement->setItemLabels(ProductDistrict::listData());
    $this->filter->addElementDependent($districtElement, 'region_id');

    $volume = new FilterElementUrl();
    $volume->id = 'volume_id';
    $volume->label = 'Объем';
    $volume->position = 400;
    $volume->setShowPopular(true);
    $countryElement->setSortingType(FilterElement::SORT_BY_POSITION);
    $volume->setItemLabels(ProductVolume::listData());
    $this->filter->addElement($volume);

    /*    $dump = new FilterElementUrl();
    $dump->id = 'dump';
    $dump->label = 'Наличие товаров';
    $dump->position = 500;
    $dump->setItemLabels(ProductDump::listData());
    $this->filter->addElement($dump);*/

    $year = new FilterElementUrl();
    $year->id = 'year_id';
    $year->label = 'Год';
    $year->position = 700;
    $year->setShowPopular(true);
    $year->setItemLabels(ProductYear::listData());
    $this->filter->addElement($year);

    $categoryElement = new FilterElementUrl();
    $categoryElement->id = 'category_id';
    $categoryElement->label = 'Производитель';
    $categoryElement->position = 999;
    $categoryElement->setShowPopular(true);
    $categoryElement->setItemLabels(ProductCategory::listData());
    $categoryElement->setHidden(true);
    $this->filter->addElement($categoryElement);

    /*
      $discount = new FilterElementCheckbox();
      $discount->id = 'price_old';
      $discount->label = 'Скидка';
      $discount->position = 80000;
      $discount->showOne = true;
      $discount->itemLabels = ['1' => 'Да'];
      $this->filter->addElement($discount);*/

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
        $parameterFilter->notice = $parameter->notice;

        $this->filter->addElement($parameterFilter);
      }
    }

    $this->filter->sortElements();
  }
}