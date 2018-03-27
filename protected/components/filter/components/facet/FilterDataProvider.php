<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product.filter
 */
namespace argilla\filter\components\facet;

use argilla\filter\components\FilterState;
use argilla\filter\components\facet\FilterProcessor;

use Yii, CDbCriteria, SqlHelper;

Yii::import('frontend.components.CacheDependency');

class FilterDataProvider
{
  /**
   * @var FacetedDataProcessor
   */
  private $amountCounter;

  /**
   * @var array
   */
  private $filteredIds;

  /**
   * @var array
   */
  private $amounts;

  private $necessaryFields;

  private $actionCriteria;

  /**
   * @param FilterState $state
   * @param CDbCriteria $actionCriteria
   * @param FilterElement[] $elements
   */
  public function __construct(FilterState $state, CDbCriteria $actionCriteria, array $elements)
  {
    $filterProcessor = new FilterProcessor($state, $elements);
    $this->amountCounter = new FacetedDataProcessor($filterProcessor);
    $this->actionCriteria = $actionCriteria;
    $this->necessaryFields = array_keys($elements);
  }

  /**
   * @return CDbCriteria
   */
  public function getFilteredCriteria()
  {
    $this->fill();

    $criteria = new CDbCriteria();
    SqlHelper::setFastInCondition($criteria, 't.id', $this->filteredIds, SqlHelper::INT_TYPE);

    return $criteria;
  }

  /**
   * @return array
   */
  public function getAmounts()
  {
    $this->fill();

    return $this->amounts;
  }

  public function getAmountsTotal()
  {
    return count($this->filteredIds);
  }

  private function fill()
  {
    if( $this->amounts === null )
    {
      $facets = FilterFacet::getInstance()->getFacets($this->actionCriteria, $this->necessaryFields);
      foreach($facets as $facet)
      {
        $this->amountCounter->collect($facet['param_id'], $facet['value'], $facet['product_id']);
      }

      $this->filteredIds = $this->amountCounter->getFilteredIds();
      $this->amounts = $this->amountCounter->getAmounts();
    }
  }
}