<?php

use argilla\elasticSearch\similar\models\Similar;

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
   * @param int[] $exclude
   *
   * @return FActiveDataProvider
   */
  public function getSimilarProducts($limit = 5, $order = 't.dump DESC', $exclude = [])
  {
    if( $this->owner->isNewRecord )
      return false;

    $criteria = new CDbCriteria();
    $criteria->compare('t.id', '<>'.$this->owner->id);

    if (!empty($exclude))
    {
        if (!is_array($exclude))
            $exclude = [$exclude];
        $criteria->addNotInCondition('t.id', $exclude);
    }

    $orderList = [
      'IF(dump > ' . ProductDump::NOT_AVAILABLE . ', 0, 1)',
      'ABS(price - '.$this->owner->getPrice().')',
    ];
    $orderList[] = $order;
    $criteria->order = implode(', ', $orderList);
    $criteria->limit = $limit;

    if( isset($this->owner->partition) )
      $criteria->compare('a.partition_id', $this->owner->partition->id);
/*    if( isset($this->owner->type) )
      $criteria->compare('a.type_id', $this->owner->type->id);

    if( isset($this->owner->category) )
      $criteria->compare('a.category_id', $this->owner->category->id);*/

    $parameterName = $this->owner->getParameterByKey('related');
    if ($parameterName && !empty($parameterName->values))
    {
      $criteria->join = 'JOIN '.ProductParameter::table().' AS param ON t.id = param.product_id AND param.param_id = ' . $parameterName['id'];
      $ids = Arr::getColumn($parameterName->values, 'id');
      $criteria->compare('param.variant_id', $ids);
    }
    else
    {
      $criteria->compare('t.id', 0);
    }

    $list = new ProductList($criteria, null, false);

    return $list->getDataProvider();
  }

  /**
   * @return null|Showcase
   * @throws CException
   */
  public function getElasticSimilarTabs()
  {
    /**
     * @var Similar[] $similarList
     */
    if( !($similarList = $this->owner->section->getAssociationForMe(Similar::class)->getModels()) )
      return null;

    $tabs = new Showcase(new CDbCriteria(), false);
    foreach($similarList as $similar)
    {
      $elastic = new \argilla\elasticSearch\similar\SimilarProductClient();
      $productIdList = $elastic->getSimilarForProduct($this->owner, $similar->id);
      $criteria = new CDbCriteria();
      $criteria->addInCondition('t.id', $productIdList);
      $criteria->order = "FIND_IN_SET(t.id, '".implode(',', $productIdList)."')";
      $criteria->limit = 12;

      $tabs->createTabByCriteria($similar->tab_name, $criteria, [], false);
    }

    return $tabs;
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