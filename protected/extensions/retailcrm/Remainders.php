<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\retailCrm;

use argilla\ext\retailCrm\components\api\elements\RertailCrmStoreOffer;
use argilla\ext\retailCrm\components\api\elements\RertailCrmStoreRemainder;
use argilla\ext\retailCrm\components\api\RetailCrmApi;
use Yii, Buffer, CDbCriteria, CEvent, DaoWarehouse, ProductSqlIterator, Arr;

Yii::import('frontend.share.components.product.ProductSqlIterator');
Yii::import('frontend.share.helpers.Arr');
Yii::import('frontend.extensions.argillaImport.components.base.buffer.Buffer');
Yii::import('frontend.share.components.dao.DaoWarehouse');

class Remainders
{
  private $retailCrmBuffer;

  private $dao;

  private $dumpList = [];

  private $warehouses = [];

  public function __construct()
  {
    $this->retailCrmBuffer = $this->createBuffer();
    $this->dao = new DaoWarehouse();
    $this->warehouses = [
      7 => 'a7528717-c99e-11e1-b96d-1c6f65de1ed4' // Основной склад
    ];
  }

  public function setToRetail()
  {
    $iterator = $this->createIterator();

    foreach($iterator as $product)
    {
      $this->fillRetailCrmData($product);
    }

    $this->retailCrmBuffer->raiseEventOnFull();
  }

  private function fillRetailCrmData(array $product)
  {
    $offer = new RertailCrmStoreOffer();
    $offer->setExternalId($product['id']);
    //$offer->setXmlId($product['sync_id']);

    foreach($this->warehouses as $retailWarehouseId => $warehouseId)
    {
      if( !isset($this->dumpList[$product['sync_id']],$this->dumpList[$product['sync_id']][$warehouseId]) )
        continue;

      $amount = $this->dumpList[$product['sync_id']][$warehouseId];

      $store = new RertailCrmStoreRemainder();
      $store->setAvailable($amount);
      $store->setCode($warehouseId);
      $offer->addStore($store);

      $this->retailCrmBuffer->add($offer);
    }
  }

  private function createBuffer()
  {
    $retailCrmBuffer = new Buffer(240);
    $retailCrmBuffer->setOnFullEventHandler(function ($data) {
      if( empty($data) )
        return;

      $retailCrmApi = new RetailCrmApi();
      $retailCrmApi->updateRemainders($data);
    });

    return $retailCrmBuffer;
  }

  /**
   * @return ProductSqlIterator|array
   * @throws \CException
   */
  private function createIterator()
  {
    $criteria = new CDbCriteria();
    $criteria->addCondition('sync_id != ""');

    $iterator = new ProductSqlIterator($criteria);
    $iterator->primaryKey = 'sync_id';
    $iterator->attachEventHandler('onFetchData', [$this, 'fillRemainders']);

    return $iterator;
  }

  public function fillRemainders(CEvent $event)
  {
    $syncIdList = $event->params['keys'];
    $this->dumpList = [];
    $data = $this->dao->getRemaindersByAttributes(['product_sync_id' => $syncIdList]);
    foreach($data as $item)
    {
      $this->dumpList[$item['product_sync_id']][$item['warehouse_sync_id']] = $item['amount'];
    }
  }
}