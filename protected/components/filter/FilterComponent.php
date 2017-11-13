<?php
namespace argilla\filter;

use argilla\filter\components\count\AbstractFilterCounter;
use argilla\filter\components\count\ElasticFilterCounter;
use argilla\filter\components\count\FacetFilterCounter;
use argilla\filter\components\ElementFactory;

use CHtml, Yii, CApplicationComponent, CDbCriteria;

use UrlStateStorage, InterfaceStateStorage, Filter;
use FilterElementUrl, FilterElementUrlRange, FilterElementSlider, FilterElement;
use ProductCountry, ProductType, ProductRegion, ProductDistrict, ProductVolume, ProductYear, ProductCategory, ProductParameterName, FilterElementUrlColor, FilterElementUrlParameter;

Yii::import('frontend.models.product.filter.components.UrlStateStorage');

/**
 * Class FilterComponent
 * типы elastic или facet
 */
class FilterComponent extends CApplicationComponent
{
  public $counterType = 'facet';

  public $type = 'url';

  public function createFilter($filerKey)
  {
    if( !in_array($this->counterType, ['facet', 'elastic']) )
      throw new \RuntimeException('counterType может быть facet или elastic');

    $counter = $this->counterType === 'facet' ? new FacetFilterCounter() : new ElasticFilterCounter();

    return $this->createOldFilter($filerKey, new UrlStateStorage(), $counter);
    //return $this->createNewFilter($filerKey, new UrlStateStorage(), $counter);
  }

  private function createNewFilter($filerKey, InterfaceStateStorage $stateStorage, AbstractFilterCounter $filterCounter)
  {
    $elementFactory = new ElementFactory();
    $elementFactory->crateUrlFilter($filerKey, $stateStorage, $filterCounter);
  }

  private function createOldFilter($filerKey, InterfaceStateStorage $stateStorage, AbstractFilterCounter $filterCounter)
  {
    $filter = new Filter($filerKey, $stateStorage, $filterCounter);

    $fastDelivery = new FilterElementUrl();

    $fastDelivery->id = 'quick_delivery';
    $fastDelivery->label = 'Срочная доставка';
    $fastDelivery->position = 50;
    $fastDelivery->setItemLabels([1 => 'Да']);
    $fastDelivery->showOne = true;
    $filter->addElement($fastDelivery);

    $type = new FilterElementUrl();
    $type->id = 'type_id';
    $type->label = 'Цвет';
    $type->position = 100;
    $type->setItemLabels(CHtml::listData(ProductType::model()->findAll(), 'id', 'name'));
    $filter->addElement($type);

    $daoFacet = new \DaoFacet();
    $range = json_decode($daoFacet->getParameterByAttributes(['parameter' => 'price'])['filter_data'], true);
    $price = new FilterElementUrlRange();
    $price->id = 'price';
    $price->label = 'Цена руб.';
    $price->position = 200;
    $price->setRanges(\Arr::convertRangeToFilterLabels($range));
    $filter->addElement($price);

    $price = new FilterElementSlider();
    $price->id = 'price_slider';
    $price->label = 'Цена руб.';
    $price->position = 200;
    $filter->addElement($price);

    $countryElement = new FilterElementUrl();
    $countryElement->id = 'country_id';
    $countryElement->label = 'Страна';
    $countryElement->position = 300;
    $countryElement->setShowPopular(true);
    $countryElement->setItemLabels(ProductCountry::listData());
    $countryElement->setSortingType(FilterElement::SORT_BY_POSITION);
    $filter->addElement($countryElement);

    $regionElement = new FilterElementUrl();
    $regionElement->id = 'region_id';
    $regionElement->label = 'Регион';
    $regionElement->position = 301;
    $regionElement->setShowPopular(true);
    $regionElement->setItemLabels(ProductRegion::listData());
    $filter->addElementDependent($regionElement, 'country_id');

    $districtElement = new FilterElementUrl();
    $districtElement->id = 'district_id';
    $districtElement->label = 'Район';
    $districtElement->position = 302;
    $districtElement->setShowPopular(true);
    $districtElement->setItemLabels(ProductDistrict::listData());
    $filter->addElementDependent($districtElement, 'region_id');

    $volume = new FilterElementUrl();
    $volume->id = 'volume_id';
    $volume->label = 'Объем';
    $volume->position = 400;
    $volume->setShowPopular(true);
    $countryElement->setSortingType(FilterElement::SORT_BY_POSITION);
    $volume->setItemLabels(ProductVolume::listData());
    $filter->addElement($volume);

    $year = new FilterElementUrl();
    $year->id = 'year_id';
    $year->label = 'Год';
    $year->position = 700;
    $year->setShowPopular(true);
    $year->setItemLabels(ProductYear::listData());
    $filter->addElement($year);

    $categoryElement = new FilterElementUrl();
    $categoryElement->id = 'category_id';
    $categoryElement->label = 'Производитель';
    $categoryElement->position = 999;
    $categoryElement->setShowPopular(true);
    $categoryElement->setItemLabels(ProductCategory::listData());
    $categoryElement->setHidden(true);
    $filter->addElement($categoryElement);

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

        $filter->addElement($slider);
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
        $parameterFilter->setVariants($parameter->variants);
        $parameterFilter->setShowPopular($parameter->show_popular);
        $parameterFilter->notice = $parameter->notice;

        $filter->addElement($parameterFilter);
      }
    }

    $filter->sortElements();

    return $filter;
  }
}