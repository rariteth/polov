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
 * @property integer $status_call
 * @property integer $hit
 * @property integer $action
 * @property integer $sale
 * @property integer $rating
 * @property integer $recommendable
 * @property integer $profit
 * @property string $sync_id
 * @property string $score_percent
 * @property integer $index_notice
 * @property integer $set
 * @property integer $bottles_box
 * @property ProductPartition $partition
 * @property ProductSection $section
 * @property ProductType $type
 * @property ProductCategory $category
 * @property ProductYear $year
 * @property ProductCountry $country
 * @property ProductRegion $region
 * @property ProductDistrict $district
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

  public function __get($name)
  {
    if( in_array($name, array('price', 'price_old', 'articul')) )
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
      //'partition' => array(self::HAS_ONE, 'ProductPartition', array('partition_id' => 'id'), 'through' => 'assignment'),
      'section' => array(self::HAS_ONE, 'ProductSection', array('section_id' => 'id'), 'through' => 'assignment'),
      'type' => array(self::HAS_ONE, 'ProductType', array('type_id' => 'id'), 'through' => 'assignment'),
      'category' => array(self::HAS_ONE, 'ProductCategory', array('category_id' => 'id'), 'through' => 'assignment'),
      'country' => array(self::HAS_ONE, 'ProductCountry', array('country_id' => 'id'), 'through' => 'assignment'),
      'region' => array(self::HAS_ONE, 'ProductRegion', array('region_id' => 'id'), 'through' => 'assignment'),
      'district' => array(self::HAS_ONE, 'ProductDistrict', array('district_id' => 'id'), 'through' => 'assignment'),
      'year' => array(self::HAS_ONE, 'ProductYear', array('year_id' => 'id'), 'through' => 'assignment'),
      //'offerRelations' => array(self::HAS_MANY, 'ProductOffer', array('product_id' => 'id')),
      'associations' => array(self::HAS_MANY, 'Association', 'src_id', 'on' => 'src_frontend="Product"'),
      //'videos' => array(self::HAS_MANY, 'ProductVideo', 'parent'),
      'volume' => array(self::BELONGS_TO, 'ProductVolume', 'volume_id'),
    );
  }

  public function getCompositionDataProvider()
  {
    return $this->getAssociationForMe('Product')->getList()->getDataProvider();
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return array(
      'order' => $alias.'.position',
    );
  }

  public function scopes()
  {
    $alias = $this->getTableAlias(false, false);

    return array(
      'visible' => array(
        'condition' => $alias.'.visible=1 AND a.visible=1',
        'order' => $alias.'.position',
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

  public function innerCollectionItems()
  {
    $items = [];

    $items[] = new FCollectionCustomParameter('Код на сайте', $this->getCode(), 'code');

    if( !empty($this->volume) )
    {
      $items[] = new FCollectionCustomParameter('Объем', $this->volume->name, 'volume');
    }

    if( !empty($this->year) )
    {
      $items[] = new FCollectionCustomParameter('Винтаж', $this->year->name, 'year');
    }

    if( $this->set )
    $items[] = new FCollectionCustomParameter('Сет', 'Да', 'set');

    return $items;
  }

  public function getCode()
  {
    return $this->id;
  }

  public function getArticul()
  {
    return $this->sync_id;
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

  public function getScore()
  {
    if( $this->set )
      return null;

    return WineHelper::calcScore($this->getPrice(), $this->score_percent);
  }

  public function getBreadcrumb()
  {
    $dictionary = [
      'Игристое вино',
      CHtml::value($this, 'section.name'),
    ];

    $name = trim($this->name);

    /**
     * Если строка $haystack начинается с $needle возвращаем количество символов
     * которые необходимо вырезать с начала строки. Иначе возвращаем false
     * @param $haystack
     * @param $needle
     *
     * @return bool|int
     */
    $subString = function ($haystack, $needle)
    {
      return ($pos = mb_stripos($haystack, $needle)) === 0 && ($len = mb_strlen($needle)) > 0 ? $len : false;
    };

    foreach($dictionary as $keyword)
      if( ($pos = $subString($name, $keyword)) !== false )
        return trim(mb_substr($name, $pos));

    return $name;
  }

  public function isProfiable()
  {
    return $this->getProfit() > -1;
  }

  public function getProfit()
  {
    return (int)$this->margin;
  }

  /**
   * @return bool Можно ли купить ящик
   */
  public function isBoxPayable()
  {
    return empty($this->getPriceOld()) && $this->bottles_box > 1;
  }

  public function getBoxPrice()
  {
    if(!$this->isBoxPayable())
      throw new DomainException('Данный товар не продаётся ящиками.');
    return $this->bottles_box * $this->getPrice();
  }

  public function getBoxPriceWithDiscount($discount = 0.10)
  {
    return $this->getBoxPrice() - ($this->getBoxPrice() * $discount);
  }

  public function getBoxPriceEconomy()
  {
    return $this->getBoxPrice() - $this->getBoxPriceWithDiscount();
  }
}