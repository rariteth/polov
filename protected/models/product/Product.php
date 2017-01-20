<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>, Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product
 */
Yii::import('frontend.models.product.components.OfferSorter');
/**
 * Class Product
 *
 * @method static Product model(string $class = __CLASS__)
 * @method Product visible() scope
 *
 * @property integer $id
 * @property integer $parent
 * @property integer $position
 * @property string $url
 * @property string $name
 * @property string $articul
 * @property string $currency_id
 * @property string $notice
 * @property string $content
 * @property string $parentsName
 *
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
 * @property integer $special_price
 * @property integer $found_cheaper
 * @property integer $better_price
 * @property integer $rent
 *
 * @property ProductPartition $partition
 * @property ProductSection $section
 * @property ProductType $type
 * @property ProductCollection $collection
 * @property ProductCategory $category
 * @property ProductYear $year
 * @property ProductParameterName[] $parameters
 * @property ProductOffer[] $offerRelations
 * @property News[] $reviews
 * @property ProductVideo[] $videos
 *
 * @mixin FCollectionElementBehavior
 * @property integer $collectionIndex
 * @property integer $collectionAmount
 * @property integer $collectionItems
 *
 * @mixin ProductParametersBehavior
 * @mixin ActiveImageBehavior
 * @mixin ProductDumpBehavior
 * @mixin RelatedProductsBehavior
 * @mixin TagBehavior
 * @mixin FeatureBehavior
 * @mixin ProductGiftBehavior
 * @mixin CommonAssociationBehavior
 */
class Product extends FActiveRecord implements argilla\basket\interfaces\InterfaceBasketElement
{
  use argilla\basket\traits\PriceTrait;
  use argilla\basket\traits\DiscountPromoCode;

  protected $offers;

  /**
   * @var RemainderList
   */
  protected $reminderList;

  /**
   * @var UserRemainderList
   */
  protected $userReminderList;

  /**
   * @var FActiveDataProvider $colorDataProvider
   */
  protected $colorDataProvider;

  protected $yearYearList;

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
      'productGiftBehavior' => array('class' => 'ProductGiftBehavior'),
      'commonAssociationBehavior' => array('class' => 'backend.modules.product.modules.commonAssociation.frontend.CommonAssociationBehavior'),
    );
  }

  public function relations()
  {
    return array(
      'assignment' => array(self::HAS_ONE, 'ProductAssignment', 'product_id', 'alias' => 'a'),
      'partition' => array(self::HAS_ONE, 'ProductPartition', array('partition_id' => 'id'), 'through' => 'assignment'),
      'section' => array(self::HAS_ONE, 'ProductSection', array('section_id' => 'id'), 'through' => 'assignment'),
      'type' => array(self::HAS_ONE, 'ProductType', array('type_id' => 'id'), 'through' => 'assignment'),
      'collection' => array(self::HAS_ONE, 'ProductCollection', array('collection_id' => 'id'), 'through' => 'assignment'),
      'category' => array(self::HAS_ONE, 'ProductCategory', array('category_id' => 'id'), 'through' => 'assignment'),
      'year' => array(self::HAS_ONE, 'ProductYear', array('year_id' => 'id'), 'through' => 'assignment'),
      'offerRelations' => array(self::HAS_MANY, 'ProductOffer', array('product_id' => 'id')),
      'associations' => array(self::HAS_MANY, 'Association', 'src_id', 'on' => 'src_frontend="Product"'),
      'reviews' => array(self::HAS_MANY, 'News', 'dst_id', 'on' => 'dst_frontend="News"', 'through' => 'associations',
        'condition' => "reviews.section_id = :section",
        'params' => [':section' => NewsSection::ID_REVIEW]
      ),
      'videos' => array(self::HAS_MANY, 'ProductVideo', 'parent'),
    );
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
    $data = array('partition' => $this->partition->url, 'url' => $this->url);

    return $absolute ? Yii::app()->createAbsoluteUrl($route, $data) : Yii::app()->createUrl($route, $data);
  }

  /**
   * @param bool $filterNotAvailable
   *
   * @return array|ProductOffer[]
   */
  public function getOffers($filterNotAvailable = true)
  {
    if( is_null($this->offers) )
    {
      $this->offers = $this->setOffers($this->offerRelations);
    }

    if( !$filterNotAvailable )
      return $this->offers;

    return array_filter($this->offers, function(ProductOffer $value){
      return $value->isAvailable();
    });
  }

  public function setOffers($offers)
  {
    $sorter = new OfferSorter();
    $this->offers = $sorter->sortBySize($offers);
  }

  public function getSomeOffer()
  {
    $offers = $this->getOffers(false);

    return empty($offers) ? null : Arr::reset($offers);
  }

  public function isSetOffers($filterNotAvailable = true)
  {
    return count($this->getOffers($filterNotAvailable)) > 0;
  }

  public function isMoreOneOffer($filterNotAvailable = true)
  {
    return count($this->getOffers($filterNotAvailable)) > 1;
  }

  public function hasSizeParameters($filterNotAvailable = true)
  {
    foreach($this->getOffers($filterNotAvailable) as $offer)
      foreach(array(ProductOfferParam::SIZE_UNIVERSAL_BIKES_OFFER, ProductOfferParam::SIZE_PRODUCER_BIKES_OFFER, ProductOfferParam::SIZE_UNIVERSAL_ACTIVE_REST, ProductOfferParam::SIZE_PRODUCER_ACTIVE_REST) as $id)
        if( ($parameter = $offer->getParameter($id)) && !empty($parameter['variant_name']) )
          return true;

    return false;
  }

  public function setRemainderList($reminderList)
  {
    $this->reminderList = $reminderList;
  }

  public function getRemainderList()
  {
    if( !$this->isSetOffers() )
      return null;

    if( !isset($this->reminderList) )
    {
      $remainderManager = new RemainderManager();
      $this->reminderList = $remainderManager->createRemainderListByOffers($this->getOffers(false));
    }

    if( $this->reminderList->isEmpty() )
      return null;

    return $this->reminderList;
  }

  public function getUserRemainderList()
  {
    if( !$this->isSetOffers() )
      return null;

    if( !isset($this->userReminderList) )
    {
      $remainderManager = new RemainderManager();
      $this->userReminderList = $remainderManager->createUserRemainderListByOffers($this->getOffers(false));
    }

    if( $this->userReminderList->isEmpty() )
      return null;

    return $this->userReminderList;
  }

  /**
   * @return MinishopRemainderList | null
   */
  public function getMinishopRemainderList()
  {
    if( !$this->isSetOffers() )
      return null;

    $remainders = new MinishopRemainderList($this->getOffers(false));
    return $remainders->isEmpty() ? null : $remainders;
  }

  public function isCreditAvailable()
  {
    return $this->getPrice() > 3000;
  }

  public function getCreditPrice()
  {
    return $this->getPrice() * 0.1;
  }

  public function isRentAvailable()
  {
    return (bool) $this->rent;
  }

  public function getRentPrice()
  {
    return $this->getPrice() / 5;
  }

  public function getName()
  {
    return $this->name;
  }

  /**
   * @return Product[]
   */
  public function getServices()
  {
    if( !isset($this->type) )
      return array();

    return $this->type->getAssociationForMe('Product')->getModels();
  }

  public function isService()
  {
    if( !isset($this->section) )
      return false;

    if( in_array($this->section->id, ProductSection::SERVICES_ID_LIST) )
      return true;

    return false;
  }

  /**
   * @param $withOwner
   *
   * @return FActiveDataProvider
   * @throws CHttpException
   */
  public function getColorDataProvider()
  {
    if( is_null($this->colorDataProvider) )
    {
      $this->colorDataProvider = $this->getCommonAssociation('color', true)->getList(new CDbCriteria())->getDataProvider();
    }

    return $this->colorDataProvider;
  }

  /**
   * @return FActiveDataProvider
   * @throws CHttpException
   */
  public function getAssociationYearList()
  {
    if( is_null($this->yearYearList) )
    {
      $this->yearYearList = [];
      /**
       * @var Product $product
       */
      $dataProvider = $this->getCommonAssociation('year_association')->getList()->getDataProvider();
      foreach($dataProvider->getData() as $product)
      {
        if( empty($product->year) )
          continue;

        if( isset($this->yearYearList[$product->year->name]) )
          continue;

        $this->yearYearList[$product->year->name] = $product->getUrl();
        ksort($this->yearYearList);
      }
    }

    return $this->yearYearList;
  }

  /**
   * @return bool
   */
  public function isBike()
  {
    if( !isset($this->section) )
      return false;

    if( $this->section->id == ProductSection::BIKES_ID )
      return true;

    return false;
  }

  public function isNotAvailable()
  {
    return $this->dump == ProductDump::NOT_AVAILABLE;
  }

  public function isAvailable()
  {
    return !$this->isNotAvailable();
  }

  public function innerCollectionItems()
  {
    $parameters = array();

    if( $this->status_call )
    {
      $parameters[] = new FCollectionHiddenParameter('Статус звоните', 'status_call');
    }

    foreach($this->getGifts() as $product)
    {
      $offer = $product->getSomeOffer();

      $articul = !empty($product->articul) ? " (артикул {$offer->articul})" : '';
      $parameter = new FCollectionCustomParameter('Подарок: ', $product->getHeader().$articul, SportivHelper::GIFT_OFFER_TYPE, $offer->id);
      $parameter->setOrderItemPrice($product->getPrice());
      $parameter->setOrderItemAmount($this->collectionAmount);

      $parameters[] = $parameter;
    }

    if( !empty($this->section) )
      $parameters[] = new FCollectionHiddenParameter('sectionName', $this->section->name);

    return $parameters;
  }

  public function getGetExternalId()
  {
    return $this->sync_id;
  }

  /**
   * @return \argilla\order\domains\Delivery
   */
  public function getDelivery()
  {
    $deliveryCalculator = new \argilla\deliveryCalculator\domains\ProductDeliveryCalculator();
    return $deliveryCalculator->calculateDelivery($this, OrderDeliveryType::DELIVERY_MOSCOW);
  }
}