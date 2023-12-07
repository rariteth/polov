<?php
namespace argilla\modules\yandexYml\components;

use argilla\catalog\yml\activeRecord\Offer;
use argilla\catalog\yml\activeRecord\OfferParam;
use argilla\catalog\yml\activeRecord\ParamName;
use argilla\catalog\yml\activeRecord\Product;
use argilla\catalog\yml\activeRecord\ProductParam;
use argilla\catalog\yml\repository\YmlRepositoryOffersInterface;
use argilla\core\buffer\Buffer;
use argilla\core\db\dbConnectionBridge\YiiDbConnection;
use argilla\modules\paymentSystem\tests\dataMapper\DbConnectionFactory;
use argilla\modules\remainder\components\logisticRules\LogisticRuleFactory;
use argilla\modules\remainder\RemainderConfig;
use DaoProduct;
use http\Exception\RuntimeException;
use Yii, CDbCriteria;

Yii::import('share.components.product.ProductSqlIterator');

class YmlRepository implements YmlRepositoryOffersInterface
{
  public $offerCondition = [
    'condition' => 't.visible = 1 and t.dump in('.\ProductDump::AVAILABLE.') and t.price > 0',
    //'condition' => 't.visible = 1',
  ];

  public $productCondition = [
    'condition' => "t.xml = 1 AND t.archive = 0 and t.visible = 1 and t.dump in(".\ProductDump::AVAILABLE.")  and t.price > 0",
    //'condition' => "t.xml = 1 AND t.archive = 0 and t.visible = 1 and t.dump in(".\ProductDump::AVAILABLE.")  and t.price > 0 AND  t.id IN (15010, 17801, 17829)",

  ];

  /**
   * @var Offer[]
   */
  protected $offerListGroupedByProductId = [];

  /** @var Offer[]  */
  protected $offerList = [];

  /**
   * @var Product[]
   */
  protected $productList = [];

  protected $productMinPriceList = [];

  protected $daoWarehouse;

  protected $availableWarehouseIdList = [];

  public function __construct()
  {
    $this->daoWarehouse = new \DaoWarehouse();
  }

  /**
   * @return Offer[]|\Generator
   * @throws \CException
   */
  public function getOffers()
  {
    foreach($this->getProductIdIterator(200) as $productId)
    {
      //Фильтрация по assignment
      $productElement = $this->productList[$productId];
      if (!isset($productElement) )
        continue;

      if (!isset($productElement, $productElement->section, $productElement->partition))
        continue;

      if( isset($productElement->collection) && $productElement->collection->xml_exclude )
        continue;

      if( empty($productElement->image->name) )
        continue;

      /** @var Offer[] $offerList */
      /*$offerList = \Arr::get($this->offerListGroupedByProductId, $productId, []);
      foreach($offerList as $offer)
        $offer->addRelatedRecord('product', $this->productList[$productId], false);
      */

      if( empty($offerList) )
        yield $this->productList[$productId];

      foreach($offerList as $offer)
      {
        yield $offer;
      }
    }
  }

  protected function getProductIdIterator($bufferSize = 200): \Generator
  {
    //$paramNameIdList = $this->getParamNameIdList();
    $paramNameIdList = [];

    $criteria = new CDbCriteria($this->productCondition);
    $criteria->select = 't.id';
    $assignment = new \ProductAssignment();
    $assignment->addAssignmentCondition($criteria);

    $dao = new DaoProduct();
    $allProductDataList = $dao->getProductsByCriteria($criteria);

    $bufferProductIdList = [];

    foreach($allProductDataList as $item)
    {
      $bufferProductIdList[] = $item['id'];

      if(count($bufferProductIdList) == $bufferSize)
      {
        $this->fillRelatedData($bufferProductIdList, $paramNameIdList);

        foreach($bufferProductIdList as $productId)
        {
          yield $productId;
        }

        $bufferProductIdList = [];
      }
    }

    // работаем с остатком меньше $bufferSize
    if( !empty($bufferProductIdList) )
    {
      $this->fillRelatedData($bufferProductIdList, $paramNameIdList);

      foreach($bufferProductIdList as $productId)
      {
        yield $productId;
      }
    }
  }

  protected function fillRelatedData($productIdList, $paramNameIdList)
  {
    $this->setProducts($productIdList);
    $this->setProductParams($paramNameIdList);
    //$this->setProductsMinList($productIdList);
    $this->setOffers($productIdList);
    //$this->setOfferParams($paramNameIdList);
    //$this->setProductParamsForOffer();
  }
  
  protected function setProducts($productIdList)
  {
    $productCriteria = new CDbCriteria();
    $productCriteria->index = 'id';
    $productCriteria->addInCondition('t.id', $productIdList);
    $productCriteria->with = [
      'partition',
      'section',
      'collection',
      'image',
    ];

    $this->productList = Product::model()->findAll($productCriteria);
  }

  protected function setProductsMinList(array $productIdList)
  {
    $criteria = new CDbCriteria();
    $criteria->distinct = true;
    \SqlHelper::setFastInCondition($criteria, 'product_sync_id', $productIdList, \SqlHelper::STRING_TYPE);
    \SqlHelper::setFastInCondition($criteria, 'warehouse_sync_id', $this->availableWarehouseIdList, \SqlHelper::STRING_TYPE);
    $criteria->addCondition('price > 0');
    $criteria->order = 'price ASC';
    $criteria->group = 'product_sync_id';
    $remainders = $this->daoWarehouse->getRemaindersByCriteria($criteria);

    $this->productMinPriceList = [];
    foreach($remainders as $remainder)
    {
      $this->productMinPriceList[$remainder['product_sync_id']] = $remainder['price'];
    }
  }

  protected function setOffers($productIdList)
  {
    $offerCriteria = new \CDbCriteria($this->offerCondition);
    $offerCriteria->addInCondition('t.product_id', $productIdList);

    $this->offerListGroupedByProductId = [];
    $this->offerList = [];
    foreach(Offer::model()->findAll($offerCriteria) as $offer)
    {
      $this->offerList[$offer->id] = $offer;
      $this->offerListGroupedByProductId[$offer->product_id][$offer->id] = $offer;
    }
  }
  
  protected function setProductParamsForOffer()
  {
    foreach($this->offerList as $offer)
    {
      if( !($productParams = $this->productList[$offer->product_id]->params) )
        continue;

      $paramsNameIdListFromOffers = array_map(function(OfferParam $param) {
        return $param->name->id;
      }, $offer->params);

      array_walk($productParams, function(ProductParam $param) use ($paramsNameIdListFromOffers, $offer) {
        if( array_search($param->name->id, $paramsNameIdListFromOffers) !== false )
          return;

        $offer->addRelatedRecord('params', $param, true);
      });
    }
  }
  
  protected function setOfferParams($paramNameIdList)
  {
    array_walk($this->offerList, function(Offer $offer) {
      $offer->params = [];
    });

    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.param_id', $paramNameIdList);
    $criteria->addInCondition('offer_id', array_keys($this->offerList));
    $criteria->with = [
      'name',
      'variant'
    ];

    $offerParameters = OfferParam::model()->findAll($criteria);

    foreach($offerParameters as $offerParameter)
    {
      $this->offerList[$offerParameter->offer_id]->addRelatedRecord('params', $offerParameter, true);
    }
  }
  
  protected function setProductParams($paramNameIdList)
  {
    array_walk($this->productList, function(Product $product) {
      $product->params = [];
    });

    $criteria = new CDbCriteria();
    $criteria->addInCondition('t.param_id', $paramNameIdList);
    $criteria->addInCondition('product_id', array_keys($this->productList));
    $criteria->with = [
      'name',
      'variant'
    ];

    $productParameters = ProductParam::model()->findAll($criteria);

    foreach($productParameters as $productParameter)
    {
      $this->productList[$productParameter->product_id]->addRelatedRecord('params', $productParameter, true);
    }
  }

  protected function setRegionPrice($productIdList)
  {

  }
  /**
   * @return array
   */
  protected function getParamNameIdList()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('yandex_yml', 1);
    $criteria->select = 'id';
    $criteria->index = 'id';

    return array_keys(ParamName::model()->findAll($criteria));
  }
}