<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\filter\components;

use argilla\filter\components\count\AbstractFilterCounter;
use argilla\filter\components\elements\FilterElement;
use argilla\filter\components\elements\FilterElementCheckbox;
use argilla\filter\components\elements\FilterElementParameter;
use argilla\filter\components\elements\FilterElementParameterColor;
use argilla\filter\components\elements\FilterElementRadio;
use argilla\filter\components\elements\FilterElementRange;
use argilla\filter\components\elements\url\FilterElementUrl;
use argilla\filter\components\elements\url\FilterElementUrlColor;
use argilla\filter\components\elements\url\FilterElementUrlParameter;
use argilla\filter\components\elements\url\FilterElementUrlRange;
use argilla\filter\components\storage\InterfaceStateStorage;
use argilla\filter\components\storage\SessionStateStorage;
use argilla\filter\components\storage\UrlStateStorage;

use argilla\filter\components\count\FacetFilterCounter;
use argilla\filter\components\count\ElasticFilterCounter;

use argilla\filter\components\Filter;

use argilla\filter\components\elements\FilterElementSlider;

use argilla\filter\FilterComponent;
use Yii, CDbCriteria, RuntimeException, CHtml, Arr;

//use Filter, FilterElement, FilterElementSlider, FilterElementRadio, FilterElementCheckbox, FilterElementRange, FilterElementParameterColor, FilterElementParameter;
//use FilterElementUrlRange, FilterElementUrl, FilterElementUrlParameter;
use DaoCommon, DaoParameter, DaoFacet, DaoAssignment, AssignmentHelper, SortingHelper;

Yii::import('frontend.share.components.dao.DaoParameter');
Yii::import('frontend.share.helpers.SortingHelper');
Yii::import('frontend.share.helpers.AssignmentHelper');
Yii::import('frontend.share.helpers.Arr');

class ElementFactory
{
  const TYPE_URL = 'url';

  const TYPE_SESSION = 'session';

  const TYPE_GET = 'get';

  public $elementDataList;

  protected $groups = [];

  public function createFilter($filterKey, $type, $counterType)
  {
    if( !in_array($type, [self::TYPE_URL, self::TYPE_SESSION, self::TYPE_GET]) )
      throw new RuntimeException('Не известный тип фильтра '.$type);

    /**
     * @var InterfaceStateStorage $storage
     */
    switch($type)
    {
      case self::TYPE_URL:
        $storage = new UrlStateStorage();
        break;

      case self::TYPE_SESSION:
        $storage = new SessionStateStorage();
        break;

      case self::TYPE_GET:
        $storage = new SessionStateStorage();
        break;
    }

    $filter = new Filter($filterKey, $storage, $this->createCounter($counterType));
    $this->setElements($filter, $storage);
    $filter->elements()->sort();

    return $filter;
  }

  public function setElements(Filter $filter, $stateStorage)
  {
    $elementList = $this->getElementDataList();
    $this->getExtendedData($elementList);

    foreach($elementList as $elementData)
    {
      if( !$this->resolveByGroup($elementData) )
        continue;

      if( $stateStorage instanceof UrlStateStorage )
      {
        $element = $this->createUrlElement($elementData);
      }
      else
      {
        $element = $this->createElement($elementData);
      }

      if( is_null($element) )
        continue;

      if( $parentElementId = Arr::get($elementData, 'parent') )
      {
        $parentParameter = Arr::get($elementList[$parentElementId], 'parameter');
        $filter->addElementDependent($element, $parentParameter);
      }
      else
      {
        $filter->addElement($element);
      }
    }

    return $filter;
  }

  public function setElementDataList($elementDataList)
  {
    $this->elementDataList = Arr::indexBy($elementDataList, 'id');
  }

  public function filterByGroups($groups)
  {
    foreach($groups as $group)
    {
      $this->groups[$group] = $group;
    }
  }

  protected function createElement($elementData)
  {
    /**
     * @var FilterElement $element
     */
    switch($elementData['filter_type'])
    {
      case 'range':
        $element = new FilterElementRange();
        $element->setRanges(Arr::convertRangeToFilterLabels(json_decode($elementData['filter_data'], true)));
        break;

      case 'radio':
        $element = new FilterElementRadio();
        break;

      case 'checkbox':

        if( $elementData['field_type'] == 'parameter' )
          $element = new FilterElementParameter();
        else
          $element = new FilterElementCheckbox();

        break;

      case 'color':
        $element = new FilterElementParameterColor();
        break;

      case 'slider':
        $element = new FilterElementSlider();
        $element->step = $elementData['slider_step'];
        $element->borderRange = $elementData['slider_border_range'];
        break;
    }

    $this->setElementOtherProperties($element, $elementData);

    return $element;
  }

  protected function createUrlElement($elementData)
  {
    $element = null;

    switch($elementData['filter_type'])
    {
      case 'range':
        $element = new FilterElementUrlRange();
        $element->setRanges(Arr::convertRangeToFilterLabels(json_decode($elementData['filter_data'], true)));
        break;

      case 'checkbox':
      case 'radio':
        if( $elementData['field_type'] == 'parameter' )
          $element = new FilterElementUrlParameter();
        else
          $element = new FilterElementUrl();
        break;

      case 'color':
        $element = new FilterElementUrlColor();
        break;
    }

    if( !is_null($element) )
      $this->setElementOtherProperties($element, $elementData);

    return $element;
  }

  /**
   * @param FilterElement $element
   * @param array $elementData
   */
  protected function setElementOtherProperties($element, $elementData)
  {
    $element->id = $elementData['parameter'];
    $element->label = $elementData['name'];
    $element->position = $elementData['position'];
    $element->setItemLabels(CHtml::listData($elementData['items'], 'id', 'name'));
    $element->notice = $elementData['notice'];
    $element->parent = $elementData['parent'];

    if( $element instanceof FilterElementUrlParameter || $element instanceof FilterElementParameter )
    {
      $element->setVariants($elementData['items']);
    }

    if( $elementData['show_popular'] )
    {
      $element->setShowPopular(true);
    }

    if( $elementData['hidden'] && method_exists($element, 'setHidden') )
      $element->setHidden(true);

    if( $elementData['show_one'] )
      $element->showOne = true;

    if( $elementData['default_value'] )
      $element->setDefault($elementData['default_value']);

    if( isset($elementData['sorting_type']) )
    {
      $element->setSortingType($elementData['sorting_type']);
    }
  }

  protected function getExtendedData(&$elementList)
  {
    $parameters = [];
    $assignments = [];
    $productFields = [];
    foreach($elementList as $index => $element)
    {
      if( $element['field_type'] == 'parameter' )
        $parameters[] = $element['parameter'];
      else if( $element['field_type'] == 'assignment' )
        $assignments[] = $element['parameter'];
      else if( $element['field_type'] == 'product' )
        $productFields[] = $element['parameter'];
    }

    $productData = [];
    foreach($productFields as $productField)
    {
      $table = '{{product_'.strtr($productField, ['_id' => '']).'}}';

      $daoCommon = new DaoCommon($table);
      if( $daoCommon->isTableExists() )
        $productData[$productField] = $daoCommon->getAll();
    }

    $daoParameter = new DaoParameter();
    $parametersData = $daoParameter->getParametersNameByAttributes(['id' => $parameters], false, 'id');
    $groupedVariantsData = Arr::indexBy($daoParameter->getVariantsByAttributes(['param_id' => $parameters]), 'param_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);

    $daoAssignment = new DaoAssignment();
    $assignmentData = [];
    foreach($assignments as $assignment)
    {
      $attributes = ['visible' => 1];

      // to-do: Жесткое связывание
      if( $assignment == 'collection_id' )
        $attributes['discontinued'] = 0;

      $assignmentData[$assignment] = $daoAssignment->getStructureElements(AssignmentHelper::fieldToTableName($assignment), $attributes);
    }

    foreach($elementList as $index => $element)
    {
      $items = [];

      if( $element['field_type'] == 'parameter' )
      {
        $items = Arr::get($groupedVariantsData, $element['parameter'], []);

        if( empty($element['name']) )
        {
          $elementList[$index]['name'] = Arr::get($parametersData, $element['parameter'], ['name' => ''])['name'];
        }
      }
      else if( $element['field_type'] == 'assignment' )
      {
        $items = Arr::get($assignmentData, $element['parameter'], []);
      }
      else if( $element['field_type'] == 'product' )
      {
        $items = Arr::get($productData, $element['parameter'], []);
      }

      if( !empty($items) )
      {
        if( isset(Arr::reset($items)['position']) )
          uasort($items, SortingHelper::sortByPositionName());
        else
          uasort($items, SortingHelper::sortByName());
      }

      $elementList[$index]['items'] = $items;

      if( $element['use_custom_items'] && !empty($element['filter_data']) )
      {
        $elementList[$index]['items'] = json_decode($element['filter_data'], true);
      }
    }
  }

  protected function getElementDataList()
  {
    if( is_null($this->elementDataList) )
    {
      $facetDao = new DaoFacet();
      $criteria = new CDbCriteria();
      $criteria->compare('visible', 1);
      $criteria->order = 'position';

      $this->elementDataList = Arr::indexBy($facetDao->getParametersByCriteria($criteria), 'id');
    }

    return $this->elementDataList;
  }

  protected function createCounter($counterType)
  {
    if( !in_array($counterType, ['facet', 'elastic']) )
      throw new RuntimeException('counterType может быть facet или elastic');

    return $counterType === 'facet' ? new FacetFilterCounter() : new ElasticFilterCounter();
  }

  protected function resolveByGroup($elementData)
  {
    if( !empty($this->groups) )
    {
      $groups = !empty($elementData['groups_json']) ? json_decode($elementData['groups_json'], true) : [];

      $intersect = false;

      foreach($groups as $group)
      {
        if( isset($this->groups[$group]) )
        {
          $intersect = true;
          break;
        }
      }

      if( !$intersect )
      {
        return false;
      }
    }
    else
    {
      if( $elementData['hidden'] )
        return false;
    }

    return true;
  }
}