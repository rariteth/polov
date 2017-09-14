<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product.behaviors
 * Поведение для работы с похожими и рекомендованными товарами
 * Пример:
 *  public function behaviors()
 *  {
 *    return array(
 *    ...
 *    'relatedProductsBehavior' => array(
 *       'class' => 'RelatedProductsBehavior',
 *        'groupRelatedThrough' => 'type'
 *    ),
 *    ...
 *    );
 *  }
 * @property Product $owner
 */
class RelatedProductsBehavior extends AssociationBehavior
{
  public $groupRelatedThrough = null;

  /**
   * @param int $limit
   *
   * @return FActiveDataProvider
   */
  public function getRelatedProducts($limit = 5)
  {
    if( !$relatedProductIds = $this->getAssociationForMe('Product')->getKeys() )
    {
      $relatedProductIds = $this->getRelatedGroupProducts();
    }

    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', $relatedProductIds);
    $criteria->limit = $limit;
    $criteria->order = 't.dump DESC';

    return $this->getProductList($criteria)->getDataProvider();
  }

  /**
   * Возвращает продукты, ближайшие по цене к данному
   *
   * @param int $limit
   * @param string $order
   *
   * @return FActiveDataProvider
   */
  public function getSimilarProducts($limit = 5, $order = 't.dump DESC')
  {
    if( $this->owner->isNewRecord )
      return false;

    $orderList = ['ABS(price - '.$this->owner->getPrice().')'];
    $orderList[] = $order;

    $criteria = new CDbCriteria();
    $criteria->order = implode(', ', $orderList);
    $criteria->limit = $limit;

    if( isset($this->owner->section) )
      $criteria->compare('a.section_id', $this->owner->section->id);

    if( isset($this->owner->type) )
      $criteria->compare('a.type_id', $this->owner->type->id);

    if( isset($this->owner->collection) )
      $criteria->compare('a.collection_id', $this->owner->collection->id);

    if( $sugarParameter = $this->owner->getParameterByKey(WineHelper::SUGAR_PARAMETER_KEY) )
    {
      $criteria->join = 'LEFT OUTER JOIN '.ProductParameter::table().' AS param ON param.product_id = t.id AND param.param_id = '.$sugarParameter->id;
      $criteria->compare('param.variant_id', $sugarParameter->variant->id);
    }

    return $this->getProductList($criteria)->getDataProvider();
  }

  public function elasticSimilarProducts()
  {
    $elastic = new \argilla\elasticSearch\ElasticSearchProduct();
    $query = [];
    $query['bool']['must'][] = ['term' => ['assignment.section_id' => $this->owner->section->id]];
    $query['bool']['must'][] = ['terms' => ['dump' => [1, 2]]];

    if( isset($this->owner->type) )
      $query['bool']['must'][]['term'] = ['assignment.type_id' => $this->owner->type->id];

    if( isset($this->owner->district) )
      $this->setMust($query, 'district_id', $this->owner->district->id, 4);

    if( isset($this->owner->region) )
      $this->setMust($query, 'region_id', $this->owner->region->id, 3);

    $percent = PriceHelper::calcPercent($this->owner->getPrice(), 15);

    $query['bool']['should'][]['constant_score'] = [
      'query' => ['range' => ['price' => ['gte' => $this->owner->getPrice() - $percent, 'lte' => $this->owner->getPrice() + $percent]]],
      'boost' => 2
    ];

    if( isset($this->owner->volume) )
      $this->setMust($query, 'volume_id', $this->owner->volume->id, 1.5);

    if( isset($this->owner->country) )
      $this->setMust($query, 'country_id', $this->owner->country->id, 1.4);

    if( isset($this->owner->category) )
      $this->setMust($query, 'category_id', $this->owner->category->id, 1.2);

    $paramBoostList = [
      17 => 2,
      15 => 1.3,
      3 => 1.1,
      7 => 1,
      10 => 0.9,
      12 => 0.8,
      13 => 0.7,
      5 => 0.6,
      6 => 0.5
    ];

    $daoParameter = new DaoParameter();
    $parameters = $daoParameter->getParametersByAttributes(['product_id' => $this->owner->id]);

    $groupedParameters = [];
    foreach($parameters as $parameter)
    {
      if( !isset($paramBoostList[intval($parameter['param_id'])]) )
        continue;

      $groupedParameters[$parameter['param_id']][$parameter['variant_id']] = $parameter['variant_id'];
    }

    foreach($groupedParameters as $key => $values)
    {
      $this->setMust($query, $key, $values, Arr::get($paramBoostList, $key));
    }

    $productIdList = $elastic->getSimilar($query);

    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', $productIdList);
    $criteria->order = "FIND_IN_SET(t.id, '".implode(',', $productIdList)."')";

    return $this->getProductList($criteria)->getDataProvider();
  }

  private function setMust(&$query, $key, $value, $boost = 1)
  {
    if( is_array($value) )
    {
      foreach($value as $val)
      {
        if( is_null($val) )
          continue;

        $query['bool']['should'][]['constant_score'] = [
          'boost' => $boost,
          'query' => ['match' => [$key => $val]]
        ];
      }
      /*      $query['bool']['should'][]['constant_score'] = [
          'boost' => $boost,
          'query' => ['terms' => [$key => array_keys($value)]]
        ];*/
    }
    else
    {
      $query['bool']['should'][]['constant_score'] = [
        'boost' => $boost,
        'query' => ['match' => [$key => $value]]
      ];
    }
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return ProductList
   */
  private function getProductList(CDbCriteria $criteria)
  {
    $criteria->compare('t.dump', '>'.ProductDump::NOT_AVAILABLE);
    $criteria->compare('t.id', '<>'.$this->owner->id);

    return new ProductList($criteria, null, false);
  }

  private function getRelatedGroupProducts()
  {
    $relatedProducts = array();

    try
    {
      Yii::import('backend.modules.product.modules.group.frontend.ProductGroup', true);
      $associationIds = $this->getAssociationForMe('ProductGroup')->getKeys();

      if( empty($associationIds) && !is_null($this->groupRelatedThrough) && $this->owner->{$this->groupRelatedThrough} )
        $associationIds = $this->owner->{$this->groupRelatedThrough}->getAssociationForMe('ProductGroup')->getKeys();

      /**
       * @var ProductGroup $group
       */
      foreach(ProductGroup::model()->findAllByPk($associationIds) as $group)
        $relatedProducts = CMap::mergeArray($relatedProducts, $group->getAssociationForMe('Product')->getKeys());
    }
    catch(CException $exception)
    {
    }

    return $relatedProducts;
  }
}