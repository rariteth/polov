<?php
namespace argilla\filter;

use argilla\filter\components\ElementFactory;

use argilla\filter\components\Filter;
use argilla\filter\components\interfaces\FilterMiddleWareInterface;
use RuntimeException;
use Yii, CApplicationComponent;

/**
 * Class FilterComponent
 * типы elastic или facet
 * @property \FilterHttpRequest $request
 */
class FilterComponent extends CApplicationComponent
{
  public $counterType = 'facet';

  public $type = 'url';

  public $middleware = [];

  public function createCommon($filterKey = null)
  {
    return $this->createFilter($filterKey);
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

  /**
   * @param $storageType - url или session
   */
  public function changeStorageType($storageType)
  {
    $this->type = $storageType;
  }

  /**
   * @return \FilterHttpRequest
   */
  public function getRequest()
  {
    if( !(Yii::app()->request instanceof \FilterHttpRequest) )
      throw new RuntimeException('Класс FilterHttpRequest не зарегистрирован как компонент приложения request');

    return Yii::app()->request;
  }

  private function createFilter($filterKey = null, array $groups = [])
  {
    $elementFactory = new ElementFactory();
    $elementFactory->filterByGroups($groups);
    $filter = $elementFactory->createFilter($filterKey, $this->type, $this->counterType);
    if( count($filter->elements()->getAll()) == 0 )
      return null;

    $this->applyMiddleware($filter);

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

  private function applyMiddleware(Filter $filter)
  {
    foreach($this->middleware as $middlewareItem)
    {
      /** @var FilterMiddleWareInterface $middleware */
      $middleware = new $middlewareItem;
      $middleware->run($filter);
    }
  }
}