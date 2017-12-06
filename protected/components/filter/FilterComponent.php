<?php
namespace argilla\filter;

use argilla\filter\components\ElementFactory;

use Yii, CApplicationComponent;

Yii::import('frontend.models.product.filter.components.UrlStateStorage');

/**
 * Class FilterComponent
 * типы elastic или facet
 */
class FilterComponent extends CApplicationComponent
{
  public $counterType = 'facet';

  public $type = 'url';

  public function createFilter($filterKey)
  {
    $elementFactory = new ElementFactory();
    $filter = $elementFactory->createFilter($filterKey, $this->type, $this->counterType);
    $filter->sortElements();

    return $filter;
  }

  public function createFilterForElementDataList($filterKey, $elementDataList)
  {
    $elementFactory = new ElementFactory();
    $elementFactory->setElementDataList($elementDataList);
    $filter = $elementFactory->createFilter($filterKey, $this->type, $this->counterType);
    $filter->sortElements();

    return $filter;
  }
}