<?php

namespace argilla\modules\productExportImport\repositories;

use argilla\modules\productExportImport\components\data\DataHelper;
use argilla\modules\productExportImport\entity\RowsList;
use Arr;
use DaoAssignment;
use ManyRecordInserter;

class AssignmentRepository implements RepositoryInterface
{
  protected $table = 'product_assignment';
  
  /**
   * @var DaoAssignment
   */
  protected $dao;
  
  protected $dataHelper;
  
  /**
   * AssignmentRepository constructor.
   *
   * @param string $table
   */
  public function __construct()
  {
    $this->dao = new DaoAssignment();
    $this->dataHelper = DataHelper::getInstance();
  }
  
  public function saveList(RowsList $rowsList)
  {
    $dataList = $rowsList->getFilteredRowsList($this->table, [0]); // 0 - колонка id продукта

    $dataList = array_filter($dataList, function ($v) {
        return !empty($v);
    });
    
    $productIdList = array_map(function (array $cellArray) {
      return $cellArray['id']->getFormattedValue();
    }, $dataList);
    
    $oldData = $this->getOldData($productIdList);
    $dataForWrite = $this->mergeData($oldData, $dataList);
    
    $this->update($dataForWrite);
    $this->deleteOld($dataForWrite);
  }
  
  
  protected function getOldData($productIdList): array
  {
    return $this->dao->getAssignmentsRawByAttributes(['product_id' => $productIdList, 'default_select' => 1]);
  }
  
  protected function mergeData($oldData, $dataList)
  {
    $oldDataGropedByProductIdDataList = Arr::indexBy($oldData, 'product_id');
    
    $dataList = $this->dataHelper->extractAllValues($dataList);
    foreach($dataList as $index => $itemArray)
    {
      $productId = Arr::cut($dataList[$index], 'id');
      $dataList[$index]['product_id'] = $productId;
      $dataList[$index]['default_select'] = 1;
      
      array_walk($dataList[$index], function (&$item) {
        if( empty($item) )
          $item = "0";
      });
    }
    
    $mergedData = DataHelper::getInstance()->mergeOnlyNewData($dataList, $oldDataGropedByProductIdDataList, 'product_id');
    
    return $mergedData;
  }
  
  protected function update(array $dataList)
  {
    if( empty($dataList) )
      return;
    
    // ManyRecordInserter::REPLACE_INTO_MODE удалит все связанные по внешним ключам записи, поэтому оталючаем проверку
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
    $updator = $this->dao->createAssignmentInsertor(1000, ManyRecordInserter::REPLACE_INTO_MODE);
    $updator->setAttributesList($dataList);
    $updator->save(true);
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
  }
  /**
   * Удаляем дубликаты  если  возникли с default_select = 0
  */
  protected function deleteOld(array $dataList)
  {
    if( empty($dataList) )
      return;
    
    // ManyRecordInserter::REPLACE_INTO_MODE удалит все связанные по внешним ключам записи, поэтому оталючаем проверку
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
    
    foreach($dataList as $data)
    {
      unset($data['id'], $data['visible']);
      $data['default_select'] = 0;
      $this->dao->deleteAssignmentsByAttributes($data);
    }
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
  }
}