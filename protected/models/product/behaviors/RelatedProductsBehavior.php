<?php

use argilla\elasticSearch\similar\models\Similar;
use argilla\modules\remainder\components\filters\PickpointProductFilter;

Yii::import('backend.modules.product.modules.group.frontend.ProductGroup');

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
  
  private $availableProductsIdList;
  
  /**
   * @param int|null $limit
   *
   * @return FActiveDataProvider
   */
  public function getRelatedProducts(?int $limit = 5): FActiveDataProvider
  {
    $relatedProductIdsForMe = $this->getAssociationForMe('Product')->getKeys();
    $relatedProductIdsByStructure = $this->getRelatedIdListByClosestStructureEntity($this->owner);
  
    $relatedProductIds = Arr::mergeAssoc($relatedProductIdsForMe, $relatedProductIdsByStructure);
    
    return $this->getRelatedProductListByIdList($relatedProductIds, $limit)->getDataProvider();
  }
  
  public function getFilteredRelatedHardProducts(): CDataProvider
  {
    $relatedProductIds = $this->getAssociationForMe('Product')->getKeys();
    
    $productList = $this->getRelatedProductListByIdList($relatedProductIds, null);
    $productList->parametersCriteria->addCondition('t.id = '.intval(SiteHelper::PARAM_TYPE_ID), 'OR');
    
    $filteredProducts = $this->filterWithUniqueParameter($productList->getDataProvider()->getData(), SiteHelper::PARAM_TYPE_ID);
    
    return new FArrayDataProvider($filteredProducts);
  }
  
  
  /**
   * @param array $products
   * @param int $parameterId
   *
   * @return array
   * @throws CHttpException
   */
  private function filterWithUniqueParameter(array $products, int $parameterId): array
  {
    /** @var Product $product */
    $filteredProducts = [];
    foreach($products as $product)
    {
      if( !($parameter = $product->getParameterById($parameterId)) )
        continue;
      
      $filteredProducts[$parameter->variant->id] = $product;
    }
    
    return $filteredProducts;
  }
  
  /**
   * Возвращает продукты, ближайшие по цене к данному
   *
   * @param int $limit
   * @param string $order
   * @param int[] $exclude
   *
   * @return CDataProvider
   */
  public function getSimilarProducts($limit = 5, $order = 't.dump DESC', $exclude = [])
  {
    if( $this->owner->isNewRecord )
      return new CArrayDataProvider([]);
    
    $criteria = new CDbCriteria();
    $criteria->compare('t.id', '<>'.$this->owner->id);
    $criteria->compare('t.archive', 0);
    
    //$this->setAvailableProductListCondition($criteria);
    
    if( !empty($exclude) )
    {
      if( !is_array($exclude) )
        $exclude = [$exclude];
      $criteria->addNotInCondition('t.id', $exclude);
    }
    
    $orderList = [
      'dump DESC',
      'ABS(price - '.$this->owner->getPrice().')',
    ];
    
    $orderList[] = $order;
    $criteria->order = implode(', ', $orderList);
    $criteria->limit = $limit;
    
    /*if( isset($this->owner->partition) )
      $criteria->compare('a.partition_id', $this->owner->partition->id);*/
    
    if( isset($this->owner->type) )
      $criteria->compare('a.type_id', $this->owner->type->id);
    else if( isset($this->owner->section) )
      $criteria->compare('a.section_id', $this->owner->section->id);
    else if( isset($this->owner->partition) )
      $criteria->compare('a.partition_id', $this->owner->partition->id);
    
    if( isset($this->owner->category) )
      $criteria->compare('a.category_id', $this->owner->category->id);
    
    $this->setParams($criteria);
    
    $list = new ProductList($criteria, null, false);
    
    return $list->getDataProvider();
  }
  
  protected function setParams($criteria)
  {
    $parameterNameList = $this->owner->getParametersByKeys(['related']);
    
    foreach($parameterNameList as $index => $parameterName)
    {
      if( empty($parameterName->values) && empty($parameterName->value) )
        continue;
      
      $alias = 'param'.$index;
      $criteria->join .= ' JOIN '.ProductParameter::table()." AS {$alias} ON t.id = {$alias}.product_id AND {$alias}.param_id = ".$parameterName['id'];
      
      if( $parameterName->type != ProductParameterName::TYPE_TEXT )
      {
        $ids = Arr::getColumn($parameterName->values, 'id');
        $criteria->compare("{$alias}.variant_id", $ids);
      }
      else
      {
        $criteria->compare("{$alias}.value", $parameterName->value);
      }
    }
  }
  
  /**
   * @param null $limit
   *
   * @return \argilla\core\group\GroupList
   */
  public function getGroupedRelatedProducts($limit = null)
  {
    $groupList = new \argilla\core\group\GroupList();
    foreach($this->getRelatedProducts($limit)->getData() as $product)
    {
      if( !($structureEntity = $this->getStructureEntity($product)) )
        continue;
      
      $id = get_class($structureEntity).$structureEntity->id;
      
      /** @var Product $product */
      if( !($group = $groupList->getGroup($id)) )
      {
        $group = new \argilla\core\group\Group($structureEntity->name, $id);
        $groupList->addGroup($group);
      }
      $group->addItem($product);
    }
    
    return $groupList;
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
  
  private function getRelatedProductListByIdList(array $relatedProductIds, ?int $limit = 5): ProductList
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.id', $relatedProductIds);
    $criteria->compare('t.archive', 0);;
    
    //$this->setAvailableProductListCondition($criteria);
    
    if( !empty($limit) )
      $criteria->limit = $limit;
    $criteria->order = 't.dump DESC';
    
    return $this->createProductList($criteria);
  }
  
  /**
   * @param CDbCriteria $criteria
   *
   * @return ProductList
   */
  private function createProductList(CDbCriteria $criteria)
  {
    $criteria->compare('t.dump', '>'.ProductDump::NOT_AVAILABLE);
    $criteria->compare('t.id', '<>'.$this->owner->id);
    
    return new ProductList($criteria, null, false);
  }
  
  private function getStructureEntity(Product $product)
  {
    /** @var AssociationBehavior|null $structureEntity */
    $structureEntity = null;
    
    if( !empty($product->type) )
      $structureEntity = $product->type;
    else if( !empty($product->section) )
      $structureEntity = $product->section;
    else if( !empty($product->partition) )
      $structureEntity = $product->partition;
    
    return $structureEntity;
  }
  
  /**
   * @param Product $product
   *
   * @return array
   */
  private function getRelatedIdListByClosestStructureEntity(Product $product)
  {
    $relatedProducts = [];
    
    $associationIds = $product->getAssociationForMe('ProductGroup')->getKeys();
    
    $associationIds = array_merge($associationIds, $this->getReverseAssociatedProductGroupIdList($product));
    
    if( !empty($product->type) )
      $associationIds = $product->type->getAssociationForMe('ProductGroup')->getKeys();
    
    if( empty($associationIds) && !empty($product->section) )
      $associationIds = $product->section->getAssociationForMe('ProductGroup')->getKeys();
    
    if( empty($associationIds) && !empty($product->partition) )
      $associationIds = $product->partition->getAssociationForMe('ProductGroup')->getKeys();
    
    
    /**
     * @var ProductGroup $group
     */
    foreach(ProductGroup::model()->findAllByPk($associationIds) as $group)
      $relatedProducts = CMap::mergeArray($relatedProducts, $group->getAssociationForMe('Product')->getKeys());
    
    return $relatedProducts;
  }
  
  /**
   * Возвращает список id ProductGroup заданныех через обратные привязки
   *
   * @param Product $product
   *
   * @return array
   */
  protected function getReverseAssociatedProductGroupIdList(Product $product)
  {
    //Получаем обратные привязки
    $daoAssociation = new DaoAssociation();
    $reverseData = $daoAssociation->getAssociationsByAttributes([
      'dst_frontend' => 'ProductReverse',
      'dst_id' => $product->id,
      'src_frontend' => 'ProductGroup',
    ]);
    
    return array_map(function (array $item) {
      return $item['src_id'];
    }, $reverseData);
  }
  
  private function getAvailableProductsIdList(): array
  {
    if( is_null($this->availableProductsIdList) )
    {
      $ppf = new PickpointProductFilter();
      $this->availableProductsIdList = $ppf->getAvailableProductsIdList();
    }
    
    return $this->availableProductsIdList;
  }
  
  private function setAvailableProductListCondition(CDbCriteria $criteria)
  {
    if( $availableProductsIdList = $this->getAvailableProductsIdList() )
    {
      $criteria->addInCondition('t.id', $availableProductsIdList);
    }
    else
    {
      $criteria->addCondition('t.id', 0);
    }
  }
}