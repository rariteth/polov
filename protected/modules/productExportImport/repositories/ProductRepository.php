<?php

namespace argilla\modules\productExportImport\repositories;

use argilla\catalog\dto\Currency;
use argilla\catalog\dto\Dictionary;
use argilla\modules\productExportImport\entity\Cell;
use argilla\modules\productExportImport\components\data\DataHelper;
use argilla\modules\productExportImport\entity\RowsList;
use CDbCriteria;
use League\Event\Event;
use Yii, ManyRecordInserter,  Arr;

Yii::import('frontend.share.components.ManyRecordInserter');
Yii::import('frontend.share.components.dao.DaoCommon');
Yii::import('frontend.share.helpers.Arr');

class ProductRepository implements RepositoryInterface
{
  const EVENT_PRODUCTS_PART_SAVED = 'product.saved';

  /**
   * @var \DaoProduct
   */
  protected $dao;

  protected $dataHelper;

  protected $backupSyncIdList = [];

  protected $table = 'product';

  public function __construct()
  {
    $this->dao = new \DaoProduct();
    $this->dataHelper = DataHelper::getInstance();
  }

  public function saveList(RowsList $rowsList)
  {
    $dataList = $rowsList->getFilteredRowsList($this->table);
      
    if($insertData = $this->filterInsertOnly($dataList))
    {
      $this->generateTempSyncIdList($insertData);
      $this->createRecordsWithOnlyIds($insertData);
      $this->setIdList($insertData);
      $this->restoreBackupSyncId($insertData);
      $this->generateSimpleUrl($insertData);
    }

    $this->update($dataList);
      
    $rowsList->emit(self::EVENT_PRODUCTS_PART_SAVED, $dataList, $rowsList);
  }

  public function createIterator(CDbCriteria $criteria = null, $chunkSize = 1000): \SqlIterator
  {
    if(is_null($criteria))
      $criteria = new CDbCriteria();

    return $this->dao->createProductIterator($criteria, $chunkSize);
  }

  protected function generateSimpleUrl(array $rowsArray)
  {
    array_walk($rowsArray, function($cellsArray) {
      /** @var Cell[] $cellsArray */
      if( !isset($cellsArray['url']) || !isset($cellsArray['name']) )
        return;

      if( !empty($cellsArray['url']->getFormattedValue()) )
        return;

      $cellsArray['url']->setFormattedValue(\Utils::translite($cellsArray['name']->getFormattedValue()));
    });
  }

  protected function createRecordsWithOnlyIds($dataList)
  {
    $insertor = $this->dao->createInsertor();
    $insertor->setAttributesList($this->dataHelper->extractFieldsValues(['id', 'sync_id'], $dataList));
    $insertor->save(true);
  }

  protected function filterInsertOnly(array $rowsArray)
  {
    return array_filter($rowsArray, function ($cellsArray) {
      /** @var Cell[] $cellsArray */
      return empty($cellsArray['id']) || empty($cellsArray['id']->getFormattedValue());
    });
  }

  protected function generateTempSyncIdList(array $rowsArray)
  {
    $this->backupSyncIdList = [];
    $counter = 0;

    array_walk($rowsArray, function ($cellsArray) use(&$counter){
      /** @var Cell[] $cellsArray */
      $cellsArray['id']->setFormattedValue(null);
      $newSyncId = 'import'.$counter++;
      $this->backupSyncIdList[$newSyncId] = $cellsArray['sync_id']->getFormattedValue();
      $cellsArray['sync_id']->setFormattedValue($newSyncId);
    });
  }

  protected function setIdList(array $rowsArray)
  {
    $syncIdList = $this->dataHelper->extractFieldValues('sync_id', $rowsArray);

    $criteria = new CDbCriteria();
    $criteria->select = 'id, sync_id';
    $criteria->addInCondition('sync_id', $syncIdList);
    $idList = $this->dao->getProductsByCriteria($criteria, false, 'sync_id');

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

  protected function restoreBackupSyncId(array $rowsArray)
  {
    array_walk($rowsArray, function($cellsArray) {
      /** @var Cell[] $cellsArray */
      $syncId = $cellsArray['sync_id']->getFormattedValue();
      if(isset($this->backupSyncIdList[$syncId]))
        $cellsArray['sync_id']->setFormattedValue($this->backupSyncIdList[$syncId]);
    });
  }

  protected function update(array $dataList)
  {
    $newData = $this->dataHelper->extractAllValues($dataList);
    $this->mergeData($newData);

    // ManyRecordInserter::REPLACE_INTO_MODE удалит все связанные по внешним ключам записи, поэтому оталючаем проверку
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
    $updator = $this->dao->createInsertor(1000, ManyRecordInserter::REPLACE_INTO_MODE);
    $updator->setAttributesList($newData);
    $updator->save(true);
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
  }

  protected function mergeData(&$newData)
  {
    $productIdList = array_map(function ($array) {
      return $array['id'];
    }, $newData);

    $oldData = $this->getOldData($productIdList);
    $newData = $this->dataHelper->mergeOnlyNewData($newData, $oldData);
  }

  protected function getOldData($productIdList)
  {
    return Arr::indexBy($this->dao->getProductsByAttributes(['id' => $productIdList]), 'id');
  }
}