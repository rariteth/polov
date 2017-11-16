<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>, Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product.filter
 */
use argilla\filter\components\count\AbstractFilterCounter;
use argilla\filter\components\storage\InterfaceStateStorage;
use argilla\filter\components\FilterState;

Yii::import('frontend.models.product.filter.components.*');
Yii::import('frontend.models.product.filter.search.*');
Yii::import('backend.modules.product.models.BFacetedSearch');
Yii::import('frontend.share.helpers.SqlHelper');
Yii::import('frontend.components.CacheDependency');

/**
 * Class Filter
 * @property string $filterKey
 * @property FilterElement[] $elements
 * @property FilterRender $render
 * @property FilterState $state
 */
class Filter extends CComponent
{
  /**
   * @var FilterElement[]
   */
  private $elements = array();

  /**
   * @var FilterRender
   */
  private $render;

  private $filterKey;

  /**
   * @var FilterState
   */
  private $state;

  /**
   * @var array
   */
  private $defaultSelectedItems = array();

  /**
   * @var array
   */
  private $hideElements = array();

  /**
   * @var AbstractFilterCounter
   */
  private $filterCounter;

  /**
   * @param string $filterKey - уникальный ключ фильтра
   * @param InterfaceStateStorage $stateStorage
   * @param AbstractFilterCounter $filterCounter
   */
  public function __construct($filterKey = null, InterfaceStateStorage $stateStorage, AbstractFilterCounter $filterCounter)
  {
    if( !isset($filterKey) )
    {
      $filterKey = $this->getDefaultFilterKey();
    }
    $this->filterCounter = $filterCounter;
    $this->filterCounter->setFilter($this);

    $this->filterKey = $filterKey;
    $this->render = new FilterRender($this);
    $stateStorage->setFilterKey($this->filterKey);

    $this->state = new FilterState($stateStorage);
    $this->state->processState(Yii::app()->request->getParam($this->filterKey, []));
  }

  public function addElement(FilterElement $filterElement)
  {
    if( empty($filterElement->key) )
      $filterElement->key = $filterElement->id;
    $filterElement->setParent($this);
    $filterElement->init($this);

    $filterElement->setItemPositionList(FilterFacet::getInstance()->getPositionListByParameter($filterElement->id));
    $this->elements[$filterElement->id] = $filterElement;
    return $this;
  }

  public function addElementDependent(FilterElement $filterElement, $dependentId)
  {
    if( !$this->getState()->isSelected($dependentId) )
    {
      if( $this->getState()->isSelected($filterElement->id) )
      {
        $this->getState()->remove($filterElement->id);
        $this->getState()->save();
      }

      return;
    }

    $this->addElement($filterElement);
  }

  /**
   * @return string
   */
  public function getFilterKey()
  {
    return $this->filterKey;
  }

  /**
   * @return FilterRender
   */
  public function getRender()
  {
    return $this->render;
  }

  /**
   * @return FilterState
   */
  public function getState()
  {
    return $this->state;
  }

  /**
   * @param CDbCriteria $actionCriteria
   * @param FPagination|null $pagination
   *
   * @return CDbCriteria
   */
  public function apply(CDbCriteria $actionCriteria, $pagination = null)
  {
    // Проверяем допустимость параметров для фильтра по ссылкам
    $this->checkStateParameters();

    $cacheId = sha1(serialize(array($this->state->toArray(), SqlHelper::getCacheKeyByCriteria($actionCriteria, true), $this->elements)));

    if( $cachedData = Yii::app()->cache->get($cacheId) )
    {
      list($criteria, $itemAmounts, $this->elements, $amountTotal) = $cachedData;
    }
    else
    {
      $this->filterCounter->setActionCriteria($actionCriteria);
      $this->filterCounter->count();
      $criteria = $this->filterCounter->getFilteredCriteria();
      $itemAmounts = $this->filterCounter->getCountList();
      $amountTotal = $this->filterCounter->getTotalCount();

      Yii::app()->cache->set(
        $cacheId,
        [
          $criteria,
          $itemAmounts,
          $this->elements,
          $amountTotal
        ],
        0,
        CacheDependency::getInstance()->getFilterDependency()
      );
    }

    $this->sendAmountResponse($amountTotal);
    $this->buildItems($itemAmounts);

    return $criteria;
  }

  /**
   * @param bool $withDefault
   *
   * @return FilterElementItem[]
   */

  public function getSelectedItems($withDefault = true)
  {
    $selected = array();

    foreach($this->elements as $element)
    {
      if( $element->getDefault() )
        $this->defaultSelectedItems = CMap::mergeArray($this->defaultSelectedItems, $element->getSelectedItems());
      else
        $selected = CMap::mergeArray($selected, $element->getSelectedItems());
    }

    if( $withDefault && $this->defaultSelectedItems )
      $selected = CMap::mergeArray($this->defaultSelectedItems, $selected);

    return $selected;
  }

  public function showClearButton()
  {
    foreach($this->elements as $element)
    {
      if( !($selectedItems = $element->getSelectedItems()) )
        continue;

      if( !(Arr::reset($selectedItems)->id == $element->getDefault()) )
        return true;
    }

    return false;
  }

  /**
   * @param FilterElementItem[] $items
   */
  public function setDefaultSelectedItems($items)
  {
    $this->defaultSelectedItems = $items;
  }

  /**
   * Устанавливаем выбранные элементы фильтра из массива моделей разводной страницы
   *
   * @param array $models
   */
  public function setSelectedModels(array $models)
  {
    $items = array_reduce($models, function ($result, $model) {
      if( !($model instanceof FActiveRecord) )
        return null;

      if( $element = $this->getElementByKey(AssignmentHelper::modelToField(get_class($model)), false) )
      {
        $this->hideElements[] = $element->id;
      }

      $selectedElement = new FilterElementItemSelected();
      $selectedElement->setParent($element ? $element : null);
      $selectedElement->setLabel($model->name);

      $result[] = $selectedElement;

      return $result;
    }, []);

    $this->setDefaultSelectedItems($items);
  }

  public function removeElement($elementId)
  {
    if( isset($this->elements[$elementId]) )
      unset($this->elements[$elementId]);
  }

  /**
   * @param array $hideElements ключи или идентификаторы фильтра которые не будут возвращатся getElements
   */
  public function setHideElements(array $hideElements)
  {
    $this->hideElements = $hideElements;
  }

  /**
   * @param boolean $onlyMultiItems default true
   * @param array $excludeIds
   *
   * @return FilterElement[]
   */
  public function getElements($onlyMultiItems = false, array $excludeIds = array())
  {
    $excludeIds = CMap::mergeArray($excludeIds, $this->hideElements);

    return array_filter($this->elements, function(FilterElement $element) use ($excludeIds, $onlyMultiItems) {
      $isNotExclude = !(in_array($element->id, $excludeIds) || in_array($element->key, $excludeIds));
      $minimalAmount = $onlyMultiItems && !$element->showOne ? 1 : 0;
      $allowedByAmount = count($element->getItems()) > $minimalAmount;

      return $isNotExclude && ($allowedByAmount || $element->isSelected()) && !$element->isHidden();
    });
  }

  public function getRawElements()
  {
    return $this->elements;
  }


  /**
   * @param $key
   * @param bool|true $onlyActive
   *
   * @return FilterElement|null
   */
  public function getElementByKey($key, $onlyActive = true)
  {
    foreach($this->elements as $element)
    {
      if( $element->key == $key )
      {
        $minimalAmount = !$element->showOne ? 1 : 0;
        if( (count($element->getItems()) > $minimalAmount && $onlyActive) || $onlyActive === false )
          return $element;
      }
    }

    return null;
  }

  public function getElementsByKeys(array $keys)
  {
    return array_filter($this->elements, function(FilterElement $element) use ($keys) {
      $minimalAmount = !$element->showOne ? 1 : 0;
      return in_array($element->key, $keys) && count($element->getItems()) > $minimalAmount;
    });
  }

  /**
   * @param array $elementsIds
   */
  public function disableElements(array $elementsIds)
  {
    foreach($elementsIds as $id)
      if( isset($this->elements[$id]) )
        $this->elements[$id]->disableAll();
  }

  public function sortElements()
  {
    array_walk($this->elements, function(FilterElement $element){
      $element->position == 0 ? $element->position = 99999 : $element->position;
    });

    uasort($this->elements, function(FilterElement $a, FilterElement $b){
      return $a->position > $b->position;
    });
  }

  protected function checkStateParameters()
  {
    if( Yii::app()->request instanceof FilterHttpRequest )
    {
      $state = $this->state->toArray();
      $params = Yii::app()->request->getUrlParams();

      foreach($params as $param => $value)
      {
        if( !isset($state[$param][$value]) )
        {
          throw new Http404Exception();
        }
      }
    }
  }

  private function getDefaultFilterKey()
  {
    return preg_replace('/[^\w]/', '_', preg_replace('/\?.*/', '', Yii::app()->controller->getCurrentUrl()));
  }

  private function buildItems($itemAmounts)
  {
    foreach($this->elements as $element)
    {
      $availableValues = Arr::get($itemAmounts, $element->id, array());
      $element->buildItems($availableValues, $this->state);
    }
  }

  /**
   * @param integer $amountTotal
   */
  private function sendAmountResponse($amountTotal)
  {
    if( $this->getState()->isAmountOnly() )
    {
      echo CJSON::encode(array(
        'amount' => $amountTotal,
      ));

      Yii::app()->end();
    }
  }
}
