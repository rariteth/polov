<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\modules\remainder\components\retailCrm;

use argilla\core\buffer\Buffer;
use argilla\core\lastModify\LastModifyFileStorage;
use argilla\ext\retailCrm\components\api\elements\Coordinates;
use argilla\ext\retailCrm\components\api\elements\RertailCrmStoreOffer;
use argilla\ext\retailCrm\components\api\elements\RertailCrmStoreRemainder;
use argilla\ext\retailCrm\components\api\elements\Store;
use argilla\ext\retailCrm\components\api\elements\StoreAddress;
use argilla\ext\retailCrm\components\api\elements\StorePhone;
use argilla\ext\retailCrm\components\api\RetailCrmApi;
use argilla\ext\retailCrm\components\api\elements\Prices;
use argilla\ext\retailCrm\components\RetailCrmHelper;
use argilla\modules\remainder\RemainderConfig;
use SqlIterator;
use Yii, CDbCriteria, DaoWarehouse, ProductSqlIterator;
use SqlHelper;

Yii::import('frontend.share.components.product.ProductSqlIterator');
Yii::import('frontend.share.helpers.Arr');
Yii::import('frontend.share.helpers.SqlHelper');
Yii::import('frontend.extensions.argillaImport.components.base.buffer.Buffer');
Yii::import('frontend.share.components.dao.DaoWarehouse');

class RetailCrmRemainder
{
  private $pricesBuffer;

  /** @var DaoWarehouse */
  private $daoWarehouse;

  private $warehouses = [];

  private $productIdField;

  private $offerIdField;

  /**
   * @var RetailCrmApi
   */
  private $retailApi;

  /** @var DumpDataHandler */
  private $dumpHandler;

  private $lastModify;

  /**
   * RetailCrmRemainder constructor.
   * @throws \CException
   */
  public function __construct()
  {
    $this->pricesBuffer = $this->createPricesBuffer();

    $this->daoWarehouse = new DaoWarehouse();
    $this->warehouses = $this->daoWarehouse->getWarehousesByAttributes([]);

    $this->productIdField = RemainderConfig::getInstance()->productIdField;
    $this->offerIdField = 'id';
    $this->retailApi = new RetailCrmApi();

    $this->dumpHandler = new DumpDataHandler($this->retailApi, RemainderConfig::getInstance()->offerIdField);
    $this->lastModify = new LastModifyFileStorage('retail_crm_remainders_and_price');
  }

  public function setWarehouses()
  {
    $warehouses = $this->daoWarehouse->getWarehousesByAttributes();
    $storeList = [];
    foreach($warehouses as $warehouse)
    {
      $store = new Store();
      $store->name = trim($warehouse['name']);
      $store->email = $warehouse['email'];
      $store->code = $warehouse['sync_id'];

      if( !empty($warehouse['phones']) )
      {
        $storePhone = new StorePhone();
        $storePhone->number = $warehouse['phones'];
        $store->phone = $storePhone;
      }

      $store->active = 1;
      $address = new StoreAddress();
      $address->countryIso = "RU";
      $address->text = $warehouse['address'];

      if( !empty($warehouse['coordinates']) )
      {
        [$lat, $lon] = explode(',', $warehouse['coordinates']);
        $coordinates = new Coordinates();
        $coordinates->latitude = $lat;
        $coordinates->longitude = $lon;
        $address->coordinates = $coordinates;
      }

      $store->address = $address;
      $storeList[] = $store;
    }

    foreach($storeList as $store)
    {
      $this->retailApi->setWarehouse($store);
    }
  }

  /**
   * Выключаем активность в retailCrm у неизвестных складов
   */
  public function disableUnknownWarehouses()
  {
    $dao = new DaoWarehouse();
    $usWarehouses = $dao->getWarehousesByAttributes([], false, 'sync_id');

    $warehouseList = $this->retailApi->getWarehouseList();
    $unknownWarehouses = array_filter($warehouseList, function ($warehouse) use ($usWarehouses) {
      return !isset($usWarehouses[$warehouse['code']]) && $warehouse['active'];
    });

    array_walk($unknownWarehouses, function ($warehouse) {
      $store = new Store();
      $store->name = $warehouse['name'];
      $store->code = $warehouse['code'];
      $store->active = false;
      $this->retailApi->setWarehouse($store);
    });
  }

  /**
   * Обновляет цены и остатки в RetailCRM
   */
  public function sendPricesAndReminders()
  {
    $this->retailApi->checkSite();

    foreach($this->createPriceIterator() as $item)
    {
      $this->setPricesToBuffer($item);
    }

    $this->pricesBuffer->raiseEventOnFull();
  }

  /**
   * @return \Generator
   * @throws \CException
   */
  private function createPriceIterator()
  {
    $lastModifyDate = $this->lastModify->getDateTime()->format('Y-m-d H:i:s');

    $offerCriteria = new CDbCriteria();
    $offerCriteria->addCondition($this->offerIdField.' != ""');
    $offerCriteria->addCondition('update_at > "'.$lastModifyDate.'"');

    $iterator = new SqlIterator($offerCriteria, \DaoOffer::OFFER_TABLE, 500);
    $iterator->primaryKey = $this->offerIdField;
    $iterator->attachEventHandler('onFetchData', [$this->dumpHandler, 'handle']);

    $excludeProductIdWithOfferList = [];
    foreach($iterator as $offer)
    {
      $excludeProductIdWithOfferList[$offer['product_id']] = $offer['product_id'];
      yield $offer;
    }

    $productCriteria = new CDbCriteria();
    $productCriteria->condition = SqlHelper::createFastInCondition('id', $excludeProductIdWithOfferList, SqlHelper::INT_TYPE, true);
    $productCriteria->addCondition($this->productIdField.' != ""');
    $productCriteria->addCondition('last_modified > "'.$lastModifyDate.'"');

    $iterator = new SqlIterator($productCriteria, \DaoProduct::PRODUCT_TABLE, 500);
    $iterator->primaryKey = $this->productIdField;
    $iterator->attachEventHandler('onFetchData', [$this->dumpHandler, 'handle']);

    foreach($iterator as $product)
    {
      yield $product;
    }

    $this->lastModify->update();
  }

  /**
   * @param $item
   */
  private function setPricesToBuffer($item)
  {
    if( isset($item['product_id']) )
    {
      $externalId = RetailCrmHelper::getInstance()->createOfferId($item['id']);
    }
    else
    {
      $externalId = RetailCrmHelper::getInstance()->createProductId($item['id']);
    }

    $price = round($item['price']);
    $prices = new Prices();
    $prices->setSite($this->retailApi->config->getSite());
    $prices->setExternalId($externalId);

    //$prices->setXmlId($product['sync_id']);
    //$prices->addPrice($price, 'retail'); // розничная
    $prices->addPrice($price, 'base'); // базовая цена

    $this->pricesBuffer->add($prices);
  }

  private function createPricesBuffer()
  {
    $retailCrmBuffer = new Buffer(240);
    $retailCrmBuffer->setOnFullEventHandler(function ($data) {
      if( empty($data) )
        return;

      $retailCrmApi = new RetailCrmApi();
      $retailCrmApi->updatePrice($data);
    });

    return $retailCrmBuffer;
  }
}