<?php

namespace argilla\modules\productExportImport\repositories;

use argilla\modules\productExportImport\components\data\Cell;
use argilla\modules\productExportImport\components\data\DataHelper;
use argilla\modules\productExportImport\components\data\RowsList;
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
    $this->dataHelper = new DataHelper();
  }

  public function saveList(RowsList $rowsList)
  {
    $dataList = $rowsList->getFilteredRowsList($this->table, [0]); // 0 - колонка id продукта

    $productIdList = array_map(function (array $cellArray) {
      return $cellArray['id']->getFormattedValue();
    }, $dataList);

    $oldData = $this->getOldData($productIdList);
    $dataForWrite = $this->mergeData($oldData, $dataList);

    $this->update($dataForWrite);
  }


  protected function getOldData($productIdList): array
  {
    return $this->dao->getAssignmentsRawByAttributes(['product_id' => $productIdList]);
  }

  protected function mergeData($oldData, $dataList)
  {
    $oldDataGropedByProductIdDataList = Arr::indexBy($oldData, 'product_id');
    $mergedData = [];

    foreach($this->dataHelper->extractAllValues($dataList) as $itemArray)
    {
      // id - новых дынных это id продукта
      $productId = Arr::cut($itemArray, 'id');

      if( $oldDataItem = Arr::get($oldDataGropedByProductIdDataList, $productId) )
      {
        //id в $oldDataItem - это id product_assignment
        $itemArray['id'] = $oldDataItem['id'];
      }
      $itemArray['product_id'] = $productId;
      //to-do: пропускать записи в которых небыло изменений
      $mergedData[] = $itemArray;
    }

    return $mergedData;
  }

  protected function update(array $dataList)
  {
    // ManyRecordInserter::REPLACE_INTO_MODE удалит все связанные по внешним ключам записи, поэтому оталючаем проверку
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
    $updator = $this->dao->createAssignmentInsertor(1000, ManyRecordInserter::REPLACE_INTO_MODE);
    $updator->setAttributesList($dataList);
    $updator->save(true);
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
  }
}