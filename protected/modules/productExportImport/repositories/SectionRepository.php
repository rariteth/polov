<?php

namespace argilla\modules\productExportImport\repositories;

use argilla\core\traits\Singleton;
use argilla\modules\productExportImport\components\data\DataHelper;
use argilla\modules\productExportImport\entity\Row;
use argilla\modules\productExportImport\entity\RowsList;
use argilla\modules\productExportImport\components\StructureTreeManager;
use argilla\modules\productExportImport\formatters\SectionsRowFormatter;
use ManyRecordInserter;
use DaoAssignment;
use Yii;
use Arr;

Yii::import('frontend.share.helpers.AssignmentHelper');

/**
 * Class StructureRepository
 * @method static self getInstance()
 */
class SectionRepository implements RepositoryInterface
{
  use Singleton;

  /**
   * @var DaoAssignment
   */
  protected $dao;

  protected $table = 'product_assignment';

  protected $dataHelper;

  protected function init()
  {
    $this->dao = new DaoAssignment();
    $this->dataHelper = DataHelper::getInstance();
  }

  public function saveList(RowsList $rowsList)
  {
    $this->format($rowsList);
      
    $dataList = $rowsList->getFilteredRowsList($this->table, [0]); 
    //var_dump($dataList);
      
    $productIdList = array_map(function (array $cellArray) {
      return $cellArray['id']->getFormattedValue();
    }, $dataList);
      
    $oldData = $this->getOldData($productIdList);
      
    $dataForWrite = $this->mergeData($oldData, $dataList);
      
    $this->deleteOld($dataForWrite);
  
    $this->update($dataForWrite);
  }

  protected function getOldData($productIdList): array
  {
    $assignmentsData=$this->dao->getAssignmentsRawByAttributes(['product_id' => $productIdList]);

    $assignmentsOldData=[];  
    array_walk($productIdList, function ($productId) use ($assignmentsData,&$assignmentsOldData) {
       $assignmentsOldData[$productId]=['category_id'=>0,'collection_id'=>0,'type_id'=>0]; //default 
       array_walk($assignmentsData, function ($data) use ($productId,&$assignmentsOldData) {
        if($data['product_id']==$productId) $assignmentsOldData[$productId]=['category_id'=>$data['category_id'],'collection_id'=>$data['collection_id'],'type_id'=>$data['type_id']];
      });
    });
    return $assignmentsOldData; 
  }
  
  protected function mergeData($oldData, $dataList)
  {
    $dataList = $this->dataHelper->extractAllValues($dataList);
    $partitionList=Arr::indexBy($this->dao->getAssignmentsTree([]), 'dst', Arr::ALWAYS_ARRAY_INDEX_TYPE)['partition'];
      
    //var_dump($oldData);  
    //var_dump($dataList);
    $mergedData=[];
    $i=0;
    foreach($dataList as $index => $itemArray)
    {
      $productId = Arr::cut($dataList[$index], 'id');
        
      //if(empty($itemArray['section_id'])&&empty($oldData[$productId])&&empty($oldData[$productId]['category_id'])&&empty($oldData[$productId]['collection_id'])) continue;
        
      if(empty($itemArray['section_id'])) {
          /*$mergedData[$i]=array_merge($dataList[$index],$oldData[$productId]);
          $mergedData[$i]['partition_id'] = 0;
          $mergedData[$i]['section_id'] = 0;
          $mergedData[$i]['product_id'] = $productId;
          $mergedData[$i]['default_select'] = 1;
          $i++;*/
          continue;
      }
        
      foreach($itemArray['section_id'] as $key=>$sectionId){
          $partitionId=0;
          $mergedData[$i]=array_merge($dataList[$index],$oldData[$productId]);
          if(($partition=$this->searchByArr($partitionList,['src_id'=>$sectionId]))) $partitionId=$partition['dst_id'];
          $mergedData[$i]['partition_id'] = $partitionId;
          $mergedData[$i]['section_id'] = $sectionId;
          $mergedData[$i]['product_id'] = $productId;
          $mergedData[$i]['default_select'] = ($key==0?1:0);
          $i++;
      }
    }
    //var_dump($mergedData);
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
   * Удаляем старые данные
  */
  protected function deleteOld(array $dataList)
  {
    if( empty($dataList) )
      return;
    // ManyRecordInserter::REPLACE_INTO_MODE удалит все связанные по внешним ключам записи, поэтому оталючаем проверку
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
    
    foreach($dataList as $data)
    {
      $this->dao->deleteAssignmentsByAttributes(['product_id'=>$data['product_id']]);
    }
    $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
  }
    
  protected function searchByArr($list,$by)
  {
   return array_shift(array_filter($list, function ($item) use($by) {
      return isset($item[key($by)]) && $item[key($by)]==$by[key($by)];
    }));
  }

  protected function format(RowsList $rowsList)
  {
    $formatter = new SectionsRowFormatter();
    array_walk($rowsList->getRows(), function (Row $row) use ($formatter) {
      $formatter->formatRow($row);
    });
  }
}