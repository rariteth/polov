<?php

namespace argilla\modules\productExportImport\repositories;

use argilla\core\traits\Singleton;
use argilla\modules\productExportImport\components\data\DataHelper;
use argilla\modules\productExportImport\entity\Cell;
use argilla\modules\productExportImport\entity\RowsList;
use Arr;
use ManyRecordInserter;
use CDbCriteria;

/**
 * Class OfferRepository
 * @method static self getInstance()
 */
class OfferRepository extends ProductRepository
{
  use Singleton;
    
  const EVENT_PRODUCTS_PART_SAVED = 'offer.saved';

  protected $dao;
    
  protected $backupSyncIdList = [];

  protected $table = 'product_offer';

  protected $dataHelper;

  public function __construct()
  {
    $this->dao = new \DaoOffer();
    $this->dataHelper = DataHelper::getInstance();
  }
    
  /*public function saveList(RowsList $rowsList)
  {
    $dataList = $rowsList->getFilteredRowsList($this->table);
    $newData = $this->dataHelper->extractAllValues($dataList);
    $this->mergeData($newData);

    $this->update($newData);
      
    $rowsList->emit(self::EVENT_PRODUCTS_PART_SAVED, $dataList, $rowsList);
  }*/
    
  public function saveList(RowsList $rowsList)
  {
    $dataList = $rowsList->getFilteredRowsList($this->table);
      
    if($insertData = $this->filterInsertOnly($dataList))
    {
      $this->generateTempSyncIdList($insertData);
      $this->createRecordsWithOnlyIds($insertData);
      $this->setIdList($insertData);
      $this->restoreBackupSyncId($insertData);
    }

    $newData = $this->dataHelper->extractAllValues($dataList);
      
    $this->mergeData($newData);
      
    $this->update($newData);
      
    $rowsList->emit(self::EVENT_PRODUCTS_PART_SAVED, $dataList, $rowsList);
  }
    
  protected function setIdList(array $rowsArray)
  {
    $syncIdList = $this->dataHelper->extractFieldValues('sync_id', $rowsArray);

    $criteria = new CDbCriteria();
    $criteria->select = 'id, sync_id';
    $criteria->addInCondition('sync_id', $syncIdList);
    $idList = $this->dao->getOffersByCriteria($criteria, false, 'sync_id');

    array_walk($rowsArray, function (array $cellsArray) use ($idList) {
      /** @var Cell[] $cellsArray */
      $syncId = $cellsArray['sync_id']->getFormattedValue();
      if( !($id = Arr::get($idList, $syncId)) )
      {
        return;
      }

      $cellsArray['id']->setFormattedValue($id['id']);
    }, $rowsArray);
  }
    
  protected function createRecordsWithOnlyIds($dataList)
  {
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
    $insertor = $this->dao->createInsertor();
    $insertor->setAttributesList($this->dataHelper->extractFieldsValues(['id', 'sync_id'], $dataList));
    $insertor->save(true);
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
  }
    
    
  public function createIterator(CDbCriteria $criteria = null, $chunkSize = 1000): \SqlIterator
  {
    if(is_null($criteria))
      $criteria = new CDbCriteria();

    return $this->dao->createOfferIterator($criteria, $chunkSize);
  }
    

  public function updatePrices(array $rowsArray)
  {
      
    $productIdList = array_map(function (array $colsArray) {
      /** @var Cell[] $colsArray */
      return $colsArray['id']->getFormattedValue();
    }, $rowsArray);

      
    $groupedOldOffersData = [];
    $offersData = Arr::indexBy($this->dao->getOffersByAttributes(['product_id' => $productIdList]), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
    array_walk($offersData, function ($array) use(&$groupedOldOffersData) {
      if(count($array) > 1)
        return;
      $item = reset($array);
      $groupedOldOffersData[$item['product_id']] = $item;
    });

    $updateData = [];
    array_walk($rowsArray, function (array $colsArray) use(&$updateData, $groupedOldOffersData) {
      /** @var Cell[] $colsArray */
        $productId = $colsArray['id']->getFormattedValue();
        if( !isset($groupedOldOffersData[$productId]) )
          return;

        $newData = $groupedOldOffersData[$productId];

        if( isset($colsArray['price_old']) )
          $newData['price_old'] = $colsArray['price_old']->getFormattedValue();
        if( isset($colsArray['price_raw']) )
          $newData['price_raw'] = $colsArray['price_raw']->getFormattedValue();

      $updateData[$productId] = $newData;
    }, $rowsArray);

    $updateData = $this->dataHelper->mergeOnlyNewData($updateData, $groupedOldOffersData, 'product_id');

    $this->update($updateData);
  }

  protected function update($data)
  {
    // ManyRecordInserter::REPLACE_INTO_MODE удалит все связанные по внешним ключам записи, поэтому оталючаем проверку
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
    $updator = $this->dao->createInsertor(1000, ManyRecordInserter::REPLACE_INTO_MODE);
    $updator->setAttributesList($data);
    $updator->save(true);
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
  }

  protected function getOldData($offerIdList)
  {
    return Arr::indexBy($this->dao->getOffersByAttributes(['id' => $offerIdList]), 'id');
  }
}