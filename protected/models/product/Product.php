<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>, Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product
 */
Yii::import('frontend.models.product.components.OfferSorter');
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
 * @property integer $rating
 * @property integer $recommendable
 * @property string $sync_id
 * @property integer $index_notice
 * @property integer $unit
 * @property integer $width
 * @property integer $width_unit
 * @property integer $length
 * @property integer $length_unit
 * @property integer $rapport
 * @property integer $rapport_unit
 * @property integer $hide_price
 * @property ProductPartition $partition
 * @property ProductCollection $collection
 * @property ProductCategory $category
 * @property ProductCountry $country
 * @property ProductParameterName[] $parameters
 * @property ProductOffer[] $offerRelations
 * @property News[] $reviews
 * @property ProductVideo[] $videos
 * @mixin FCollectionElementBehavior
 * @property integer $collectionIndex
 * @property integer $collectionAmount
 * @property integer $collectionItems
 * @property ProductVolume $volume
 * @mixin ProductParametersBehavior
 * @mixin ActiveImageBehavior
 * @mixin ProductDumpBehavior
 * @mixin RelatedProductsBehavior
 * @mixin TagBehavior
 * @mixin FeatureBehavior
 * @mixin CommonAssociationBehavior
 * @mixin AssociationBehavior
 */
class Product extends FActiveRecord implements argilla\basket\interfaces\InterfaceBasketElement
{
  /**
   * @var RelatedProductData
   */
  protected $relatedData;

  use argilla\basket\traits\PriceTrait;
  use argilla\basket\traits\DiscountDummy;

  private $colors;

  private $companions;

  private $size;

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
      'featuresBehavior' => array('class' => 'backend.modules.product.modules.feature.frontend.FeatureBehavior'),
      'commonAssociationBehavior' => array('class' => 'backend.modules.product.modules.commonAssociation.frontend.CommonAssociationBehavior'),
      'associationBehavior' => array('class' => 'frontend.models.behaviors.AssociationBehavior'),
    );
  }

  public function relations()
  {
    return array(
      'assignment' => array(self::HAS_ONE, 'ProductAssignment', 'product_id', 'alias' => 'a'),
      'partition' => array(self::HAS_ONE, 'ProductPartition', array('partition_id' => 'id'), 'through' => 'assignment'),
      //'section' => array(self::HAS_ONE, 'ProductSection', array('section_id' => 'id'), 'through' => 'assignment'),
      //'type' => array(self::HAS_ONE, 'ProductType', array('type_id' => 'id'), 'through' => 'assignment'),
      'country' => array(self::HAS_ONE, 'ProductCountry', array('country_id' => 'id'), 'through' => 'assignment'),
      'category' => array(self::HAS_ONE, 'ProductCategory', array('category_id' => 'id'), 'through' => 'assignment'),
      'collection' => array(self::HAS_ONE, 'ProductCollection', array('collection_id' => 'id'), 'through' => 'assignment'),
      //'offerRelations' => array(self::HAS_MANY, 'ProductOffer', array('product_id' => 'id')),
      'associations' => array(self::HAS_MANY, 'Association', 'src_id', 'on' => 'src_frontend="Product"'),
    );
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return array(
      'order' => $alias.'.position ASC',
    );
  }

  public function scopes()
  {
    $alias = $this->getTableAlias(false, false);

    return array(
      'visible' => array(
        'condition' => $alias.'.visible=1 AND a.visible=1',
        'order' => $alias.'.position ASC',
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
    // Поменял это? Поменяй SearchIndexerCommand::insert()

    if( !empty($this->name_site) )
      return $this->name_site;

    $name = [];
    if( !empty($this->partition) )
      $name[] = $this->partition->name;
    if( !empty($this->category) )
      $name[] = $this->category->name;
    if( !empty($this->collection) )
      $name[] = $this->collection->name;

    $name[] = $this->articul;

    return implode(' ', $name);
  }

  /**
   * @param bool $absolute
   *
   * @return string
   */
  public function getUrl($absolute = false)
  {
    // Поменял это? Поменяй BProduct::getUrl() и CollectionsService::initItems()

    $route = 'product/one';
    $data = array(
      'url' => $this->url,
      'partition' => Arr::get($this->partition, 'url'),
      'category' => Arr::get($this->category, 'url'),
      'collection' => Arr::get($this->collection, 'url'),
    );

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

  public function innerCollectionItems()
  {
    $items = [];

    $parameters = $this->getParametersByKeys(['weight', 'length', 'width', 'height']);

    foreach($parameters as $parameter)
    {
      $param = new FCollectionCustomParameter($parameter->name, $parameter->value, $parameter->key, $parameter->variant->id);
      $items[] = $param;
    }

    return $items;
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
  public function relatedData()
  {
    if( is_null($this->relatedData) )
    {
      $this->relatedData = new RelatedProductData($this);
    }

    return $this->relatedData;
  }

  /**
   * @return array
   * @throws CHttpException
   */
  public function getColors()
  {
    if( is_null($this->colors) )
    {
      $this->colors = [];

      /**
       * @var Product $product
       */
      foreach($this->getCommonAssociation('color', false)->getModels() as $product)
      {
        $this->colors[] = [
          'id' => $product->id,
          'url' => $product->getUrl(),
          'active' => $product->id == $this->id,
          'image' => $product->image,
          'header' => $product->getHeader(),
        ];
      }
    }

    return $this->colors;
  }

  /**
   * @return array
   * @throws CHttpException
   */
  public function getCompanions()
  {
    if( is_null($this->companions) )
    {
        $this->companions = [];

        /**
         * @var Product $product
         */
        foreach($this->getCommonAssociation('companion', false)->getModels() as $product)
        {
            $this->companions[] = [
                'id' => $product->id,
                'url' => $product->getUrl(),
                'active' => $product->id == $this->id,
                'image' => $product->image,
                'price' => $product->getPrice(),
                'articul' => $product->articul,
                'header' => $product->getHeader(),
                'primaryKey' => $product->id,
                'data-type' => get_class($product),
            ];
        }
    }

    return $this->companions;
  }

  /**
   * @return ProductSize
   */
  public function size()
  {
    //to-do: Для разводных установить в productList
    if( empty($this->size) )
    {
      $this->setProductSize(new ProductSize());
    }

    $this->size->setProduct($this);

    return $this->size;
  }

  public function setProductSize(ProductSize $productSize)
  {
    $this->size = $productSize;
  }

  protected static function getIds($condition)
  {
      static $ids = [];

      $condition = trim($condition);
      if (empty($condition))
          return [];

      $cacheKey = __METHOD__.crc32($condition);
      if (Yii::app()->cache->offsetExists($cacheKey))
      {
          $ids[$condition] = Yii::app()->cache->offsetGet($cacheKey);
      }

      if (!isset($ids[$condition]))
      {
          $command = self::model()->getCommandBuilder()->createSqlCommand(null);
          $command->select = 'id';
          $command->from = self::model()->tableName();
          $command->where = $condition;

          $rows = $command->queryAll(true);
          $found = Arr::getColumn($rows, 'id');
          $found = array_filter($found);
          sort($found);

          $ids[$condition] = $found;

          Yii::app()->cache->set($cacheKey, $ids[$condition], 950, Utils::getDependency());
      }

      return $ids[$condition];
  }

  /**
   * @param CDbCriteria|null $criteria
   * @return CDbCriteria
   */
  protected static function getIdsCriteria($criteria, $condition)
  {
      if (!($criteria instanceof CDbCriteria))
          $criteria = new CDbCriteria();

      $ids = self::getIds($condition);
      if (empty($ids))
      {
          $criteria->addCondition('1=0');
      }
      else
      {
          $alias = empty($criteria->alias) ? 't' : $criteria->alias;
          $criteria->compare( "{$alias}.id", $ids);
      }

      return $criteria;
  }

  /**
   * @param CDbCriteria $criteria
   * @return CDbCriteria
   */
  public static function getIsSaleCriteria($criteria = null)
  {
      return self::getIdsCriteria($criteria, 'price_old > price');
  }

  /**
   * @param CDbCriteria $criteria
   * @return CDbCriteria
   */
  public static function getIsNewCriteria($criteria = null)
  {
    $criteria = isset($criteria) ? $criteria : new CDbCriteria();
    $criteria->compare('novelty', 1);

    return $criteria;
  }

  /**
   * @param CDbCriteria $criteria
   * @return CDbCriteria
   */
  public static function getIsHitCriteria($criteria = null)
  {
    $criteria = isset($criteria) ? $criteria : new CDbCriteria();
    $criteria->compare('spec', 1);

    return $criteria;
  }
}