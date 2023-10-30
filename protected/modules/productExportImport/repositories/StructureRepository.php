<?php

namespace argilla\modules\productExportImport\repositories;

use argilla\core\traits\Singleton;
use argilla\modules\productExportImport\entity\Cell;
use argilla\modules\productExportImport\components\data\DataHelper;
use argilla\modules\productExportImport\entity\ErrorsFactory;
use argilla\modules\productExportImport\entity\Row;
use argilla\modules\productExportImport\entity\RowsList;
use argilla\modules\productExportImport\components\StructureTreeManager;
use argilla\modules\productExportImport\formatters\AssignmentRowFormatter;
use argilla\core\logger\ILogger;
use argilla\core\logger\Logger;

use DaoAssignment;
use Yii;

Yii::import('frontend.share.helpers.AssignmentHelper');

/**
 * Class StructureRepository
 * @method static self getInstance()
 */
class StructureRepository implements RepositoryInterface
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
      
    $dataList = $rowsList->getFilteredRowsList($this->table);
    //var_dump($dataList);
    if(empty($dataList[0])) return;  
      
    if( $insertData = $this->filterInsertOnly($dataList) )
    {
        $this->insert($insertData);
    }
  }

  protected function insert(array $insertData)
  {
    $firstRowIndex = key($insertData);
      
    array_walk($insertData, function (array $cellsArray, $rowIndex) use ($firstRowIndex) {
      if( $rowIndex !== $firstRowIndex )
        StructureTreeManager::getInstance()->formatCellArray($cellsArray);

        $this->write($cellsArray);
    });
  }

  /**
   * @param $cellsArray
   */
  protected function write($cellsArray)
  {
    $groupedDataByChains = StructureTreeManager::getInstance()->groupCellArrayByChains($cellsArray);
      
    array_walk($groupedDataByChains, function (array $chain) {
      $this->checkAndSaveStructureByChain($chain);
      $this->saveTreeAssignment($chain);
    });

    StructureTreeManager::getInstance()->resetTree();
  }

  protected function checkAndSaveStructureByChain($chain)
  {
     
    $logger = new Logger('import_from_csv.log');
      
    array_walk($chain, function (Cell $cell) use ($logger) {
      if($this->isNeedWrite($cell))
      {
        if($cell->getFormattedValue()=='/bad_structure/'){
            
            $cell->error(ErrorsFactory::getInstance()->disallowCreatNew());
            $logger->warning('Новые значения структуры '.$cell->getHeaderItem()->getLabel().'=>'.$cell->getValueRaw().' при неправильной структуре. Пропуск обработки строки.');
        }
        else if( $cell->getHeaderItem()->options()->isAllowAddNew() )
          $this->saveStructureElement($cell);
        else
        {
            $cell->error(ErrorsFactory::getInstance()->disallowCreatNew());
            $logger->warning('Новые значения структуры '.$cell->getHeaderItem()->getLabel().'=>'.$cell->getValueRaw().' при отключенной опции добавления новых значений. Пропуск обработки строки.');
        }
      }
    });
  }

  protected function isNeedWrite(Cell $cell)
  {
    return !empty($cell->getFormattedValue()) && !is_numeric($cell->getFormattedValue());
  }

  protected function saveTreeAssignment($cellsArray)
  {
    $treeAssignmentDataList = StructureTreeManager::getInstance()->extractTreeAssignmentDataList($cellsArray);
      
    foreach($treeAssignmentDataList as $data)
    {
      try
      {
        $this->dao->saveAssignmentTree($data);
      }
      catch(\Throwable $throwable)
      {
        if( $throwable instanceof \CDbException && $throwable->getCode() == 23000 ); // 23000 - CDbCommand не удалось исполнить SQL-запрос: SQLSTATE[23000]: Integrity constraint violation: 1062 Duplicate entry ... for key 'PRIMARY'
        else
          throw $throwable;
      }
    }
  }

  protected function saveStructureElement(Cell $cell)
  {
    $data = [
      'name' => $cell->getFormattedValue(),
      'visible' => 1
    ];
    $structureId = $this->dao->insertStructureElement(\AssignmentHelper::fieldToTableName($cell->getHeaderItem()->getFieldName()), $data);
    $cell->setFormattedValue($structureId);
  }

  protected function filterInsertOnly(array $rowsList)
  {
    return array_filter($rowsList, function (array $cellsArray) {
      /** @var Cell[] $cellsArray */
      foreach($cellsArray as $cell)
      {
        if( $cell->getHeaderItem() == 'id' )
          continue;

        if( $this->isNeedWrite($cell) )
        {
          return true;
        }
      }

      return false;
    });
  }

  protected function format(RowsList $rowsList)
  {
    $formatter = new AssignmentRowFormatter();
    array_walk($rowsList->getRows(), function (Row $row) use ($formatter) {
      $formatter->formatRow($row);
    });
  }
}