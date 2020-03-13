<?php

namespace argilla\modules\remainder\components\retailCrm;

use argilla\core\buffer\Buffer;
use argilla\ext\retailCrm\components\api\elements\RertailCrmStoreOffer;
use argilla\ext\retailCrm\components\api\elements\RertailCrmStoreRemainder;
use argilla\ext\retailCrm\components\api\RetailCrmApi;
use argilla\ext\retailCrm\components\RetailCrmHelper;
use argilla\ext\retailCrm\components\SmartBufferManager;
use CEvent, CDbCriteria;
use DaoWarehouse, SqlHelper;

class DumpDataHandler
{
  private $remaindersBuffer;

  /** @var RetailCrmApi */
  private $retailApi;

  /** @var DaoWarehouse */
  private $daoWarehouse;

  private $purchaseList = [];

  private $warehouseList;

  private $fieldSyncOfferWithRemainder;

  public function __construct(RetailCrmApi $retailApi, $fieldSyncOfferWithRemainder)
  {
    $this->retailApi = $retailApi;
    $this->daoWarehouse = new DaoWarehouse();
    $this->remaindersBuffer = $this->createRemaindersBuffer();
    $this->fieldSyncOfferWithRemainder = $fieldSyncOfferWithRemainder;
  }

  /**
   * @param CEvent $event
   *
   * @throws \Exception
   */
  public function handle(CEvent $event)
  {
    $data = $this->getDumpsData($event);

    if( empty($data) )
      return;

    $this->sendData($data);
  }

  private function sendData($data)
  {
    $fullDataMatrix = $this->createFillRemainderMatrix($data);

    foreach($fullDataMatrix as $syncId => $item)
    {
      // В одном торговом предложении можно указать остатки до 50 складов. (Ограничение RetailCRM)
      $storageBuffer = new Buffer(50);
      $storageBuffer->setOnFullEventHandler(function ($storageList) use ($syncId) {
        $offer = new RertailCrmStoreOffer();
        $offer->setExternalId(RetailCrmHelper::getInstance()->createOfferId($syncId));
        //$offer->setXmlId($product['sync_id']);

        foreach($storageList as $item)
        {
          $offer->addStore($item);
        }

        $this->remaindersBuffer->add($offer);
      });

      foreach($item as $warehouseId => $amount)
      {
        $store = new RertailCrmStoreRemainder();
        $store->setAvailable($amount);
        $store->setCode($warehouseId);

        if( isset($this->purchaseList[$syncId]) )
          $store->setPurchasePrice($this->purchaseList[$syncId]);

        $storageBuffer->add($store);
      }

      $storageBuffer->raiseEventOnFull();
    }

    $this->remaindersBuffer->raiseEventOnFull();
  }

  /**
   * Создает полную матрицу остатков со всеми складами, для того чтобы обнулить остатки по складам по которым данные не пришли
   * @param $data
   *
   * @return array
   */
  private function createFillRemainderMatrix($data)
  {
    $fullMatrix = [];

    foreach($data as $offerId => $remainders)
    {
      $fullMatrix[$offerId] = $this->generateAllEmptyRemainders();

      foreach($remainders as $warehouseId => $amount)
      {
        $fullMatrix[$offerId][$warehouseId] = $amount;
      }
    }

    return $fullMatrix;
  }

  private function generateAllEmptyRemainders()
  {
    $allWarehouseIdList = array_keys($this->getWarehouseList());
    return array_combine($allWarehouseIdList, array_fill(0, count($allWarehouseIdList), 0));
  }

  /**
   * @param CEvent $event
   *
   * @return array
   * @throws \Exception
   */
  private function getDumpsData(CEvent $event)
  {
    /** @var \SqlIterator $iterator */
    $iterator = $event->sender;
    $keys = $event->params['keys'];

    $data = $iterator->dataProvider->getData();
    if( empty($data) )
      return [];

    $firstItem = reset($data);

    if( isset($firstItem['purchase_price']))
      $this->fillPurchasePrice($iterator);

    if( isset($firstItem['product_id']) )
    {
      $dumpData = $this->getDumpsByOffers($this->getCreateIdListByField($data, $this->fieldSyncOfferWithRemainder));

      $outputData = [];
      foreach($data as $offer)
      {
        if( isset($dumpData[$offer['sync_id']]) )
          $outputData[$offer['id']] = $dumpData[$offer['sync_id']];
        else
          $outputData[$offer['id']] = [];
      }
      return $outputData;
    }
    else
    {
      return $this->getDumpsByByProducts($keys);
    }
  }

  private function getCreateIdListByField($dataArray, $field)
  {
    $idList = [];

    foreach($dataArray as $item)
    {
      if( isset($item[$field] ) )
      $idList[$item[$field]] = $item[$field];
    }

    return $idList;
  }

  /**
   * @param array $idList
   *
   * @return array
   * @throws \Exception
   */
  private function getDumpsByOffers($idList = [])
  {
    $criteria = new CDbCriteria();

    if( empty($idList) )
      $criteria->condition = 'offer_sync_id != ""';
    else
      $criteria->condition = SqlHelper::createFastInCondition('offer_sync_id', $idList, SqlHelper::STRING_TYPE);

    $data = $this->daoWarehouse->getRemaindersByCriteria($criteria);
    $data = $this->groupDumpsData($data, 'offer_sync_id');

    //$this->appendNullData($data, $idList);

    return $data;
  }

  /**
   * @param array $idList
   *
   * @return array
   * @throws \Exception
   */
  private function getDumpsByByProducts($idList = [])
  {
    $criteria = new CDbCriteria();

    if( empty($idList) )
      $criteria->condition = 'offer_sync_id == "" AND product_sync_id != ""';
    else
      $criteria->condition = SqlHelper::createFastInCondition('product_sync_id', $idList, SqlHelper::INT_TYPE);

    $data = $this->daoWarehouse->getRemaindersByCriteria($criteria);
    $data = $this->groupDumpsData($data, 'product_sync_id');

    //$this->appendNullData($data, $idList);

    return $data;
  }

/*  private function appendNullData(&$data, $idList)
  {
    $usedIdList = array_keys($data);
    $dataWithNullAmount = array_filter($idList, function ($id) use ($usedIdList) {
      return array_search($id, $usedIdList) === false;
    });

    foreach($dataWithNullAmount as $id)
    {
      $data[$id] = $this->generateAllEmptyRemainders();
    }
  }*/

  private function createRemaindersBuffer()
  {
    //Если в одном запросе будет одинаковые externalId то зпарос не отработает (Ограничение RetailCRM)
    //По этому исаолюзуем SmartBufferManager
    $retailCrmBuffer = new SmartBufferManager(240);
    $retailCrmBuffer->setOnFullEventHandler(function ($data) {
      if( empty($data) )
        return;

      $this->retailApi->updateRemainders($data);
    });

    return $retailCrmBuffer;
  }

  private function fillPurchasePrice(\SqlIterator $iterator)
  {
    $this->purchaseList = [];

    foreach($iterator->getDataProvider()->getData() as $item)
    {
      $this->purchaseList[$item[$iterator->primaryKey]] = $item['purchase_price'];
    }
  }

  private function groupDumpsData($list, $field)
  {
    $groupedData = [];
    foreach($list as $item)
    {
      $groupedData[$item[$field]][$item['warehouse_sync_id']] = $item['amount'];
    }

    return $groupedData;
  }

  private function getWarehouseList()
  {
    if( is_null($this->warehouseList) )
    {
      $this->warehouseList = $this->daoWarehouse->getWarehousesByAttributes([], false, 'sync_id');
    }


    return $this->warehouseList;
  }
}