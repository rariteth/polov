<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\facet;

use Yii, DaoFacet, SqlHelper, Arr, CDbCriteria;
use ProductAssignment, Product, CacheDependency;

Yii::import('frontend.share.components.dao.DaoFacet');

class FilterFacet
{
  /**
   * @var DaoFacet
   */
  private $daoFacet;

  /**
   * @var FilterFacet
   */
  private static $instance = null;

  private $aliasesVariants;

  /**
   * @return FilterFacet
   */
  public static function getInstance()
  {
    if( empty(self::$instance) )
      self::$instance = new FilterFacet();

    return self::$instance;
  }

  public function __construct()
  {
    $this->daoFacet = new DaoFacet();
  }

  public function getAliasByVariant($parameter, $variant)
  {
      $ret = Arr::getValue($this->getAliasesVariants(), [$parameter, $variant, 'alias'], null);
      return (empty($ret) ? $variant : $ret);
  }

  public function getVariantByAlias($parameter, $alias)
  {
    if( !$parameterData = Arr::get($this->getAliasesVariants(), $parameter) )
      return $alias;

    foreach($parameterData as $variant => $item)
    {
      if( $item['alias'] === $alias )
        return $variant;
    }

    return $alias;
  }

  public function getPositionListByParameter($parameter)
  {
    $parameterData = Arr::get($this->getAliasesVariants(), $parameter, []);

    $positionList = [];
    foreach($parameterData as $variant => $item)
    {
      $positionList[$variant] = $item['position'];
    }

    return $positionList;
  }

  public function getAliasesVariants()
  {
    if( is_null($this->aliasesVariants) )
    {
      $this->aliasesVariants = [];
      foreach($this->daoFacet->getVariantsByAttributes([]) as $item)
      {
        $this->aliasesVariants[$item['parameter']][$item['variant']] = [
          'position' => $item['position'],
          'alias' => $item['alias'],
        ];
      }
    }

    return $this->aliasesVariants;
  }

  public function getFacets($actionCriteria, $necessaryFields)
  {
    $criteria = $this->createFacetCriteria($actionCriteria, $necessaryFields);
    $cacheKey = SqlHelper::getCacheKeyByCriteria($criteria, true);
    if( $facetList = Yii::app()->cache->get($cacheKey) )
    {
      return $facetList;
    }

    $command = Yii::app()->db->commandBuilder->createFindCommand(DaoFacet::FACETED_SEARCH_TABLE, $criteria);
    $facetList = $command->queryAll();

    Yii::app()->cache->set($cacheKey, $facetList, 0, CacheDependency::getInstance()->getFilterDependency());

    return $facetList;
  }

  /**
   * @param CDbCriteria $actionCriteria
   * @param array $necessaryFields
   *
   * @return CDbCriteria
   */
  private function createFacetCriteria(CDbCriteria $actionCriteria, array $necessaryFields = null)
  {
    $cacheKey = SqlHelper::getCacheKeyByCriteria($actionCriteria, true).serialize($necessaryFields);
    if( $facetCriteria = Yii::app()->cache->get($cacheKey) )
    {
      return $facetCriteria;
    }

    $productIds = $this->getProductsIdListByActionCriteria($actionCriteria);
    $facetCriteria = new CDbCriteria();
    $facetCriteria->distinct = true;
    $facetCriteria->select = 'product_id, param_id, value';

    if( !empty($necessaryFields) )
    {
      $facetCriteria->addInCondition('param_id', $necessaryFields);
    }

    SqlHelper::setFastInCondition($facetCriteria, 'product_id', $productIds, SqlHelper::INT_TYPE);

    Yii::app()->cache->set($cacheKey, $facetCriteria, 0, CacheDependency::getInstance()->getFilterDependency());

    return $facetCriteria;
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return array
   */
  private function getProductsIdListByActionCriteria(CDbCriteria $criteria)
  {
    $cacheKey = SqlHelper::getCacheKeyByCriteria($criteria, true);
    if( $idList = Yii::app()->cache->get($cacheKey) )
    {
      return $idList;
    }

    $criteria->select = 't.id';
    $criteria->compare('t.visible', 1);
    ProductAssignment::model()->addAssignmentCondition($criteria);
    $command = Yii::app()->db->commandBuilder->createFindCommand(Product::model()->tableName(), $criteria);

    $idList = $command->queryColumn();

    Yii::app()->cache->set($cacheKey, $idList, 0, CacheDependency::getInstance()->getFilterDependency());

    return $idList;
  }
}