<?php

namespace argilla\modules\productExportImport\service;

use argilla\core\buffer\Buffer;
use argilla\core\csv\CsvBuilder;
use argilla\modules\productExportImport\components\data\DataHelper;
use argilla\modules\productExportImport\entity\HeaderItem;
use Arr;
use CDbCriteria;
use DaoProduct;

class ExportService extends AbstractService
{
  protected $dataHelper;

  public function __construct()
  {
    parent::__construct();
    $this->dataHelper = new DataHelper();
  }

  public function export()
  {
    $iterator = $this->createIterator();
    $this->createCsv($iterator);
  }

  protected function createCsv($iterator)
  {
    $csvBuilder = new CsvBuilder($this->getCsvConfig());
    $csvBuilder->setFilePermission(0777);
    $csvBuilder->create();

    $rowDataBuffer = new Buffer(500);
    $rowDataBuffer->setOnFullEventHandler(function ($data) use ($csvBuilder) {
      $csvBuilder->writePartData($data);
    });

    $rowDataBuffer->add($this->columnConfig->getFullConfig());

    foreach($iterator as $item)
    {
      $rowDataBuffer->add($item);
    }

    $rowDataBuffer->raiseEventOnFull();
  }

  protected function createIterator()
  {
    $rowsList = [];

    $productIdList = $this->setProductsData($rowsList);
    $this->setAssignmentsData($productIdList, $rowsList);
    $this->satParametersData($productIdList, $rowsList);

    foreach($rowsList as $datum)
    {
      $this->normalizeRew($datum);
      yield $datum;
    }
  }

  protected function normalizeRew(&$row)
  {
    $maxColumnIndex = max(array_keys($row));
    for($i = 0; $i < $maxColumnIndex; $i++)
    {
      if( !isset($row[$i]) )
        $row[$i] = '';
    }
    ksort($row);
  }

  protected function setProductsData(&$rowsList)
  {
    $daoProduct = new DaoProduct();
    $criteria = new CDbCriteria();

    $headerItems = $this->columnConfig->getProductsHeaderItems();
    $criteria->select = array_map(function (HeaderItem $headerItem) {
      return $headerItem->getFieldName();
    }, $headerItems);
    $criteria->limit = 30;

    $productsData = $daoProduct->getProductsByCriteria($criteria);
    $this->createRows($rowsList, $headerItems, $productsData);
    return array_keys(Arr::indexBy($productsData, 'id'));
  }


  /**
   * @param $rowsList
   * @param HeaderItem[] $headerItems
   * @param $dataList
   * @param string $uniqueIdField
   */
  protected function createRows(&$rowsList, array $headerItems, $dataList, $uniqueIdField = 'id')
  {
    array_walk($dataList, function (array $dataItem) use (&$rowsList, $headerItems, $dataList, $uniqueIdField) {
      array_walk($headerItems, function (HeaderItem $headerItem) use (&$rowsList, $dataItem, $uniqueIdField) {
        $id = Arr::get($dataItem, $uniqueIdField);
        $rowsList[$id][$headerItem->getColumnIndex()] = Arr::get($dataItem, $headerItem->getFieldName(), '');
      });
    });
  }

  protected function setAssignmentsData($productIdList, &$rowsList)
  {
    if( !($headerItems = $this->columnConfig->getAssignmentsHeaderItems()) )
      return [];

    $filedList = [];
    $structure = [];
    array_walk($headerItems, function (HeaderItem $headerItem) use(&$filedList, &$structure) {
      $filedList[] = $headerItem->getFieldName();
      $structure[] = \AssignmentHelper::fieldToType($headerItem->getFieldName());
    });

     array_map(function (HeaderItem $headerItem) {
      return $headerItem->getFieldName();
    }, $headerItems);

    $daoStructure = new \DaoAssignment();
    $criteria = new CDbCriteria();
    $criteria->select = array_merge(['product_id'], $filedList);
    $criteria->addInCondition('product_id', $productIdList);

    $assignmentsData = $daoStructure->getAssignmentsRaw($criteria);

    static $structureData;
    if( !isset($structureData) )
      $structureData = $daoStructure->getStructureList($structure);

    foreach($assignmentsData as $index => $item)
    {
      foreach($item as $fieldName => $cell)
      {
        if( $fieldName == 'product_id' )
        {
          continue;
        }
        $structureType = \AssignmentHelper::fieldToType($fieldName);
        $assignmentsData[$index][$fieldName] = Arr::get(Arr::get($structureData, $structureType, [$structureType => '']), $cell, ['name' => ''])['name'];
      }
    }

    $this->createRows($rowsList, $headerItems, $assignmentsData, 'product_id');
  }

  protected function satParametersData($productIdList, &$fullData)
  {

  }

  protected function setRelatedValue(array $headerItems)
  {
    //$this->dataHelper
  }
}