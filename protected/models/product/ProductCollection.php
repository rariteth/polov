<?php
Yii::import('frontend.models.product.components.StatisticService');
Yii::import('frontend.models.product.components.CollectionService');

/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product
 * @method static ProductCollection model(string $class = __CLASS__)
 * @property integer $id
 * @property integer $position
 * @property string $name
 * @property string $url
 * @property string $img
 * @property FSingleImage $image
 * @property string $notice
 * @property integer $visible
 * @property string $delivery_time
 * @property integer $dump
 * @property integer $discontinued
 * @property integer $without_products
 * @property integer $hide_prices
 * @property ProductType $type
 * @property ProductCategory $category
 * @mixin FacetAliasBehavior
 */
class ProductCollection extends FActiveRecord
{
  private $novelty = null;
  
  public function behaviors()
  {
    return array(
      'imageBehavior' => array('class' => 'SingleImageBehavior', 'path' => 'collection', 'useDefaultImage' => true, 'types' => ['pre', 'fit']),
      'facetAliasBehavior' => ['class' => 'FacetAliasBehavior', 'variantAttribute' => 'id',]
    );
  }
  
  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);
    
    return array(
      'condition' => $alias.'.visible=1',
      'order' => "IF($alias.position=0, 99999, $alias.position), $alias.name",
    );
  }
  
  public function relations()
  {
    return array(
      'assignment' => array(self::HAS_ONE, 'ProductTreeAssignment', 'src_id', 'condition' => 'src="collection"'),
      'type' => array(self::HAS_ONE, 'ProductType', 'dst_id', 'condition' => 'dst="type"', 'through' => 'assignment'),
      'category' => array(self::HAS_ONE, 'ProductCategory', 'dst_id', 'condition' => 'dst="category"', 'through' => 'assignment',),
    );
  }
  
  /**
   * @param bool $absolute
   * @param int|ProductPartition $partitionId
   *
   * @return string
   */
  public function getUrl($absolute = false, $partitionId = 'auto')
  {
    $route = 'product/partition';
    
    if( $partitionId instanceof ProductPartition )
    {
      $actionParams = ['partition' => $partitionId->url];
    }
    else
    {
      if( 'auto' === $partitionId )
        $partitionId = (int)StatisticService::getInstance()->getCollectionMainPartition($this->id);
      
      if( (int)$partitionId <= 0 )
        $partitionId = ProductPartition::OBOI_ID;
      
      $actionParams = ['partition' => ProductPartition::findUrlById($partitionId)];
    }
    
    $url = $absolute ? Yii::app()->createAbsoluteUrl($route, $actionParams) : Yii::app()->createUrl($route, $actionParams);
    
    $filterParams = [
      $this->category->getParameter() => $this->category->getFacetAlias(),
      $this->getParameter() => $this->getFacetAlias(),
    ];
    
    $request = Yii::app()->request;
    if( $request instanceof FilterHttpRequest )
    {
      /** @var FilterHttpRequest $request */
      $url = $request->getFilterUrl($filterParams, $url);
    }
    
    return $url;
    /*
    $route = 'product/collectionCategory';
    $data = ['collection' => $this->url, 'category' => $this->category->url];

    return $absolute ? Yii::app()->createAbsoluteUrl($route, $data) : Yii::app()->createUrl($route, $data);
    */
  }
  
  public function isShowUrl()
  {
    return !$this->without_products && $this->isAvailable();
  }
  
  public function isAvailable()
  {
    return !$this->discontinued;
  }
  
  public function getNovelty()
  {
    if( $this->novelty === null )
    {
      $criteria = new CDbCriteria();
      $criteria->select = 't.id';
      $criteria->join = ' JOIN {{product_assignment}} as a on(a.product_id = t.id)';
      $criteria->compare('t.novelty', 1);
      $criteria->addCondition('t.visible=1 AND a.visible=1');
      $criteria->compare('a.collection_id', $this->id);
      //$criteria->group = 't.id';
  
  
      $count = Yii::app()->db->schema->commandBuilder->createCountCommand('{{product}}', $criteria)->queryScalar();
  
      $this->novelty = $count > 0 ? true : false;
    }
    
    return $this->novelty;
  }
  
}