<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\count;
use  argilla\filter\components\facet\FilterDataProvider;

class FacetFilterCounter extends AbstractFilterCounter
{
  /**
   * @var string
   */
  public $modelClass = 'Product';

  /**
   * @var string
   */
  public $facetedModelClass = 'BFacetedSearch';

  /**
   * @var FilterDataProvider
   */
  private $facetDataProvider;

  public function count()
  {
    $this->facetDataProvider = new FilterDataProvider($this->filter->getState(), $this->actionCriteria, $this->filter->getRawElements(), $this->modelClass, $this->facetedModelClass);
  }

  public function getFilteredCriteria()
  {
    return $this->facetDataProvider->getFilteredCriteria();
  }

  public function getCountList()
  {
    return $this->facetDataProvider->getAmounts();
  }

  public function getTotalCount()
  {
    return $this->facetDataProvider->getAmountsTotal();
  }
}