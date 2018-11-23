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

  public function createCommon()
  {
    return $this->createFilter(null);
  }

  public function createByGroups($groups, $filterKey = null)
  {
    return $this->createFilter($filterKey, $groups);
  }

  public function isElastic()
  {
    return $this->counterType == 'elastic';
  }

  public function isTypeUrl()
  {
    return $this->type == 'url';
  }

  private function createFilter($filterKey = null, array $groups = [])
  {
    $elementFactory = new ElementFactory();
    $elementFactory->filterByGroups($groups);
    $filter = $elementFactory->createFilter($filterKey, $this->type, $this->counterType);
    if( count($filter->elements()->getAll()) == 0 )
      return null;

    return $filter;
  }

  private function createFilterForElementDataList($filterKey = null, $elementDataList)
  {
    $elementFactory = new ElementFactory();
    $elementFactory->setElementDataList($elementDataList);
    $filter = $elementFactory->createFilter($filterKey, $this->type, $this->counterType);
    if( count($filter->elements()->getAll()) == 0 )
      return null;

    return $filter;
  }
}