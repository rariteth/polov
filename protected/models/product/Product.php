<?php

use argilla\core\property\PropertiesListInterface;

Yii::import('frontend.models.product.components.RelatedProductData');
/**
 * Class Product
 * @method static Product model(string $class = __CLASS__)
 * @method Product visible() scope
 * @property integer $id
 * @property integer $parent
 * @property integer $position
 * @property string $url
 * @property string $name
 * @property string $alt_name
 * @property string $articul
 * @property string $currency_id
 * @property string $notice
 * @property string $content
 * @property string $parentsName
 * @property integer $visible
 * @property integer $spec
 * @property integer $novelty
 * @property integer $discount
 * @property integer $main
 * @property integer $dump
 * @property integer $archive
 * @property integer $xml
 * @property integer $hit
 * @property integer $action
 * @property integer $sale
 * @property integer $recommendable
 * @property string $sync_id
 * @property string $vendor_code
 * @property string $model
 * @property integer $day_offer
 * @property integer $unit
 * @property integer $unit_in_pack
 * @property float $value_in_pack
 * @property integer $min_order_count
 * @property string $expense_on_unit
 * @property ProductPartition $partition
 * @property ProductSection $section
 * @property ProductType $type
 * @property ProductCategory $category
 * @property ProductParameterName[] $parameters
 * @property ProductOffer[] $offerRelations
 * @mixin FCollectionElementBehavior
 * @property integer $collectionIndex
 * @property integer $collectionAmount
 * @property integer $collectionItems
 * @mixin ProductParametersBehavior
 * @mixin ActiveImageBehavior
 * @mixin ProductDumpBehavior
 * @mixin RelatedProductsBehavior
 * @mixin TagBehavior
 * @mixin FeatureBehavior
 * @mixin CommonAssociationBehavior
 * @mixin AssociationBehavior
 * @mixin OfferBehavior
 * @mixin ColorBehavior
 */
class Product extends SActiveRecord implements argilla\basket\interfaces\InterfaceBasketElement, PropertiesListInterface, \argilla\basket\interfaces\MinimalOrder
{
  /**
   * @var RelatedProductData
   */
  protected $relatedData;
  
  use argilla\basket\traits\PriceTrait;
  use argilla\basket\traits\DiscountPromoCode;
  use site\traits\ProductIcons;
  use \argilla\core\property\PropertyTrait;
  
  public function __get($name)
  {
    if( in_array($name, array('price', 'price_old')) )
      throw new CHttpException(500, 'Ошибка! Прямой вызов свойства '.$name.' запрещен, используйте метод get'.Utils::toCamelCase($name));
    
    return parent::__get($name);
  }
  
  public function behaviors()
  {
    return array(
      'collectionElement' => array('class' => 'FCollectionElementBehavior'),
      'productParametersBehavior' => array('class' => 'ProductParametersBehavior'),
      'imagesBehavior' => array('class' => 'ActiveImageBehavior', 'imageClass' => 'ProductImage'),
      'productDumpBehavior' => array('class' => 'ProductDumpBehavior'),
      'relatedProductsBehavior' => array('class' => 'RelatedProductsBehavior', 'groupRelatedThrough' => 'type'),
      'tag' => array('class' => 'backend.modules.tag.behaviors.TagBehavior', 'group' => 'product'),
      //'featuresBehavior' => array('class' => 'backend.modules.product.modules.feature.frontend.FeatureBehavior'),
      'associationBehavior' => array('class' => 'frontend.models.behaviors.AssociationBehavior'),
      'offerBehavior' => array('class' => 'frontend.models.product.behaviors.OfferBehavior'),
      //'color' => ['class' => 'frontend.models.product.behaviors.ColorBehavior']
      'color' => ['class' => 'frontend.models.product.behaviors.ColorByModelBehavior'],
    );
  }
  
  public function relations()
  {
    return array(
      'assignment' => array(self::HAS_ONE, 'ProductAssignment', 'product_id', 'alias' => 'a', 'condition' => 'a.default_select = 1'),
      'partition' => array(self::HAS_ONE, 'ProductPartition', array('partition_id' => 'id'), 'through' => 'assignment'),
      'section' => array(self::HAS_ONE, 'ProductSection', array('section_id' => 'id'), 'through' => 'assignment'),
      'type' => array(self::HAS_ONE, 'ProductType', array('type_id' => 'id'), 'through' => 'assignment'),
      'category' => array(self::HAS_ONE, 'ProductCategory', array('category_id' => 'id'), 'through' => 'assignment'),
      'collection' => array(self::HAS_ONE, 'ProductCollection', array('collection_id' => 'id'), 'through' => 'assignment'),
      'offerRelations' => array(self::HAS_MANY, 'ProductOffer', array('product_id' => 'id')),
      'associations' => array(self::HAS_MANY, 'Association', 'src_id', 'on' => 'src_frontend="Product"'),
    );
  }
  
  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);
    
    return array(
      'condition' => "{$alias}.visible=1 AND {$alias}.archive=0",
      'order' => $alias.'.position',
    );
  }
  
  public function scopes()
  {
    $alias = $this->getTableAlias(false, false);
    
    return array(
      'visible' => array(
        'condition' => "{$alias}.visible=1 AND a.visible=1 AND {$alias}.archive=0",
        'order' => $alias.'.position',
        'with' => array('assignment')
      ),
      'archive' => array(
        'condition' => "{$alias}.visible=1 AND {$alias}.archive=1",
        'order' => "{$alias}.position",
        'with' => array('assignment')
      ),
      'allProducts' => array(
        'condition' => "{$alias}.visible=1 AND a.visible=1",
        'order' => "{$alias}.position",
        'with' => array('assignment')
      ),
      'main' => array(
        'condition' => $alias.'.main=1'
      )
    );
  }
  
  /**
   * @return string
   */
  public function getHeader()
  {
    return !empty($this->name_site) ? $this->name_site : $this->name;
  }
  
  /**
   * @param bool $absolute
   *
   * @return string
   */
  public function getUrl($absolute = false)
  {
    $route = 'product/one';
    $data = array('url' => $this->url);
    
    return $absolute ? Yii::app()->createAbsoluteUrl($route, $data) : Yii::app()->createUrl($route, $data);
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function isNotAvailable()
  {
    return $this->dump == ProductDump::NOT_AVAILABLE;
  }
  
  public function isAvailable()
  {
    return !$this->isNotAvailable();
  }
  
  public function getGetExternalId()
  {
    return $this->sync_id;
  }
  
  public function getCode()
  {
    return $this->id;
  }
  
  public function getArticul()
  {
    return $this->articul;
  }
  
  /**
   * @return RelatedProductData
   */
  public function getRelatedData()
  {
    if( is_null($this->relatedData) )
    {
      $this->relatedData = new RelatedProductData($this);
    }
    
    return $this->relatedData;
  }
  
  public function hasGift()
  {
    return $this->has_gift;
  }
  
  public function innerCollectionItems()
  {
    $retailCrmParams = [];
    
    return $retailCrmParams;
  }
  
  /**
   * Возврашенные свойства будут записаны в \argilla\order\entity\Product в properties
   * @return array
   */
  public function getPropertiesList(): array
  {
    $propertiesList = [];
    
    if( floatval($this->value_in_pack) > 0 )
      $propertiesList['value_in_pack'] = $this->value_in_pack;
    
    if( floatval($this->getMinimalOrder()) > 0 )
      $propertiesList['min_order_count'] = $this->getMinimalOrder();
    
    return $propertiesList;
  }
  
  public function getProduct(): self
  {
    return $this;
  }
  
  public function getMinimalOrder(): float
  {
    return ($this->getPresetOffer() && !empty(($minOrderCount = $this->getPresetOffer()->min_order_count))) ? $minOrderCount : $this->min_order_count;
  }
  
  public function getUnitAmount()
  {
    return floatval($this->value_in_pack);
  }
}
