<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components;

use argilla\filter\components\count\AbstractFilterCounter;
use InterfaceStateStorage, Filter;
use FilterElementUrlRange, FilterElementUrl;

class ElementFactory
{
  public function crateUrlFilter($filerKey, InterfaceStateStorage $stateStorage, AbstractFilterCounter $filterCounter)
  {
    $filter = new Filter($filerKey, $stateStorage, $filterCounter);

    $elementList = $this->getElementDataList();
    $this->getExtendedData($elementList);

    foreach($this->getElementDataList() as $elementData)
    {
      $element = $this->createUrlElement($elementData);
      $filter->addElement($element);
    }

    return $filter;
  }

  protected function createUrlElement($elementData)
  {
    switch($elementData['filter_type'])
    {
      case 'range':
        $element = new FilterElementUrlRange();
        $element->setRanges(\Arr::convertRangeToFilterLabels($elementData['filter_data']));
      break;

      case 'radio':
        $element = new FilterElementUrl();
      break;
    }

    $element->id = $elementData['parameter'];
    $element->label = $elementData['name'];
    $element->position = $elementData['position'];

    if( $elementData['show_popular'] )
      $element->setShowPopular(true);

    if( $elementData['hidden'] )
      $element->setHidden(true);

    //$element->setSortingType(FilterElement::SORT_BY_POSITION);
    //$categoryElement->setItemLabels(ProductCategory::listData());

    return $element;
  }

  protected function getExtendedData(&$elementList)
  {
    $parameters = [];
    $assignments = [];
    foreach($elementList as $element)
    {
      if( $element['field_type'] == 'parameter' )
        $parameters[] = $element['parameter'];
      if( $element['field_type'] == 'assignment' )
        $assignments[] = $element['parameter'];
    }

    $daoParameter = new \DaoParameter();
    $parametersData = $daoParameter->getParametersNameByAttributes(['id' => $parameters]);
    $variantsData = $daoParameter->getVariantsByAttributes(['param_id' => $parameters]);
  }

  protected function getElementDataList()
  {
    $facetDao = new \DaoFacet();
    $criteria = new \CDbCriteria();
    $criteria->compare('visible', 1);
    $criteria->order = 'position';

    return $facetDao->getParametersByCriteria($criteria);
  }
}