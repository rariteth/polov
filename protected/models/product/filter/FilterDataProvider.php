<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product.filter
 */
class FilterDataProvider
{
  /**
   * @var CDbCommandBuilder
   */
  private $builder;

  /**
   * @var CDbCriteria
   */
  private $facetedCriteria;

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

  /**
   * @param FilterState $state
   * @param CDbCriteria $actionCriteria
   * @param FilterElement[] $elements
   */
  public function __construct(FilterState $state, CDbCriteria $actionCriteria, array $elements)
  {
    $this->builder = new CDbCommandBuilder(Yii::app()->db->getSchema());
    $this->amountCounter = new FacetedDataProcessor(new FilterProcessor($state, $elements));

    $necessaryFields = array_keys($elements);
    //$necessaryFields = null;

    $this->setFacetedCriteria($actionCriteria, $necessaryFields);
  }

  /**
   * @return CDbCriteria
   */
  public function getFilteredCriteria()
  {
    $this->fetchData();

    $criteria = new CDbCriteria();
    SqlHelper::setFastInCondition($criteria, 't.id', $this->filteredIds, SqlHelper::INT_TYPE);

    return $criteria;
  }

  /**
   * @return array
   */
  public function getAmounts()
  {
    $this->fetchData();

    return $this->amounts;
  }

  public function getAmountsTotal()
  {
    return count($this->filteredIds);
  }

  private function fetchData()
  {
    if( $this->amounts === null )
    {
      foreach($this->getFacetedData() as $data)
      {
        $this->amountCounter->prepare($data['param_id'], $data['value'], $data['product_id']);
      }

      $this->filteredIds = $this->amountCounter->getFilteredIds();
      $this->amounts = $this->amountCounter->getAmounts();
    }
  }

  /**
   * @param CDbCriteria $actionCriteria
   * @param array $necessaryFields
   */
  private function setFacetedCriteria(CDbCriteria $actionCriteria, array $necessaryFields = null)
  {
    $productIds = $this->getProductsByActionCriteria($actionCriteria);

    $this->facetedCriteria = new CDbCriteria();
    $this->facetedCriteria->distinct = true;
    $this->facetedCriteria->select = 'product_id, param_id, value';

    if( !empty($necessaryFields) )
    {
      $this->facetedCriteria->addInCondition('param_id', $necessaryFields);
    }

    SqlHelper::setFastInCondition($this->facetedCriteria, 'product_id', $productIds, SqlHelper::INT_TYPE);
  }

  /**
   * @return array
   */
  private function getFacetedData()
  {
    $command = $this->builder->createFindCommand(BFacetedSearch::model()->tableName(), $this->facetedCriteria);

    return $command->queryAll();
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return array
   */
  private function getProductsByActionCriteria(CDbCriteria $criteria)
  {
    $criteria->select = 't.id';
    $criteria->compare('t.visible', 1);

    ProductAssignment::model()->addAssignmentCondition($criteria);
    $command = $this->builder->createFindCommand(Product::model()->tableName(), $criteria);

    return $command->queryColumn();
  }
}