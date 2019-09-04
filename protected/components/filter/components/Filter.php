<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>, Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product.filter
 */
namespace argilla\filter\components;

use argilla\filter\components\count\AbstractFilterCounter;
use argilla\filter\components\ElementList;
use argilla\filter\components\elements\FilterElementSlider;
use argilla\filter\components\elements\items\FilterElementItem;
use argilla\filter\components\elements\items\FilterElementItemSelected;
use argilla\filter\components\storage\InterfaceStateStorage;
use argilla\filter\components\elements\FilterElement;
use argilla\filter\components\facet\FilterFacet;

use argilla\filter\components\ui\FilterUi;
use Yii, SortingHelper, CDbCriteria, SqlHelper, CacheDependency, Arr, CMap, CJSON;
use FPagination, SActiveRecord, AssignmentHelper, FilterHttpRequest, Http404Exception;

Yii::import('backend.modules.product.models.BFacetedSearch');
Yii::import('frontend.share.helpers.SqlHelper');
Yii::import('frontend.components.CacheDependency');

/**
 * Class Filter
 */
class Filter
{
  /**
   * @var FilterUi
   */
  private $ui;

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
   * @var AbstractFilterCounter
   */
  private $filterCounter;

  /**
   * @var ElementList
   */
  private $elementList;

  private $amount = 0;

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
    $this->ui = new FilterUi($this);
    $stateStorage->setFilterKey($this->filterKey);

    $this->state = new FilterState($stateStorage);
    $this->state->processState($this->filterKey);

    $this->elementList = new ElementList();
  }

  public function addElement(FilterElement $filterElement)
  {
    if( empty($filterElement->key) )
      $filterElement->key = $filterElement->id;
    $filterElement->setParent($this);
    $filterElement->init($this);

    $filterElement->setItemPositionList(FilterFacet::getInstance()->getPositionListByParameter($filterElement->id));
    $this->elementList->add($filterElement);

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
   * @return ElementList
   */
  public function elements()
  {
    return $this->elementList;
  }

  /**
   * @return string
   */
  public function getFilterKey()
  {
    return $this->filterKey;
  }

  /**
   * @return FilterUi
   */
  public function ui()
  {
    return $this->ui;
  }

  /**
   * @return FilterState
   */
  public function getState()
  {
    return $this->state;
  }

  /**
   * @return array
   */
  public function getAvailableStateData()
  {
    $paramList = $this->getState()->toArray();

    foreach($paramList as $elementKey => $items)
    {
      foreach($items as $item)
      {
        if( $element = $this->elements()->getByKey($elementKey) )
        {
          if( !isset($element->getItems()[$item]) )
            unset($paramList[$elementKey][$item]);
        }
        else
        {
          unset($paramList[$elementKey]);
        }
      }
    }

    return $paramList;
  }

  /**
   * @param CDbCriteria $actionCriteria
   * @param FPagination|null $pagination
   *
   * @return CDbCriteria
   * @throws Http404Exception
   */
  public function apply(CDbCriteria $actionCriteria, $pagination = null)
  {
    if( !is_null($pagination) )
    {
      $this->filterCounter->setSize($pagination->getPageSize());
      $this->filterCounter->setOffset($pagination->getOffset());
    }

    // Проверяем допустимость параметров для фильтра по ссылкам
    $this->checkStateParameters();

    $cacheId = sha1(serialize(array($this->state->toArray(), SqlHelper::getCacheKeyByCriteria($actionCriteria, false), $this->elements()->getAll())));

    if( $cachedData = Yii::app()->cache->get($cacheId) )
    {
      list($criteria, $itemAmounts, $elements, $amountTotal) = $cachedData;

      //проставляем правильные ссылки на объект фильтра, полсле десериализации из кэша
      foreach($elements as $element)
      {
        $element->parent = $this;
      }

      $this->elements()->addArray($elements);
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
          $this->elements()->getAll(),
          $amountTotal
        ],
        500
      );
    }

    if( !is_null($pagination) )
    {
      $pagination->setItemCount($amountTotal);
    }

    $this->sendAmountResponse($amountTotal);
    $this->buildItems($itemAmounts);
    $this->amount = $amountTotal;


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

    foreach($this->elements()->getAll() as $element)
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
    foreach($this->elements()->getAll() as $element)
    {
      if( $element instanceof FilterElementSlider )
      {
        if( !empty($element->selected) )
          return true;
      }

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
      if( !($model instanceof SActiveRecord) )
        return null;

      if( $element = $this->elements()->filter()->byIdList([AssignmentHelper::modelToField(get_class($model))])->getOne() )
      {
        $element->setHidden(true);
      }

      $selectedElement = new FilterElementItemSelected();
      $selectedElement->setParent($element ? $element : null);
      $selectedElement->setLabel($model->name);

      $result[] = $selectedElement;

      return $result;
    }, []);

    $this->setDefaultSelectedItems($items);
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

  /**
   * Возвращает количество найденных записей
   * @return int
   */
  public function getAmount()
  {
    return $this->amount;
  }

  protected function checkStateParameters()
  {
    if( Yii::app()->request instanceof FilterHttpRequest )
    {
      // Пропускаем проверку для уточнения значений слайдера
      if( $this->getState()->isAmountOnly() )
        return;

      $state = $this->state->toArray();
      $params = Yii::app()->request->getUrlParams();

      foreach($params as $param => $valueList)
      {
        foreach($valueList as $value)
        {
          if( !isset($state[$param][$value]) )
          {
            throw new Http404Exception();
          }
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
    foreach($this->elements()->getAll() as $element)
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