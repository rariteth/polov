<?php

namespace argilla\modules\productExportImport\service;

use argilla\core\buffer\Buffer;
use argilla\core\csv\CsvBuilder;

use argilla\modules\productExportImport\entity\HeaderItem;
use argilla\modules\productExportImport\repositories\ParameterRepository;
use argilla\modules\productExportImport\repositories\ProductRepository;
use Arr;
use CDbCriteria;
use DaoProduct;

class ExportService extends AbstractService
{
  protected $parameterRepository;

  protected $productRepository;

  protected $exportCriteria;

  public function __construct()
  {
    parent::__construct();

    $this->parameterRepository = new ParameterRepository();
    $this->productRepository = new ProductRepository();
    $this->exportCriteria = new CDbCriteria();
  }

  /**
   * @param mixed $exportCriteria
   *
   * @return ExportService
   */
  public function setExportCriteria(CDbCriteria $exportCriteria)
  {
    $this->exportCriteria = $exportCriteria;

    return $this;
  }

  public function export()
  {
    $this->columnConfig->validateUniqueFields();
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

    $rowDataBuffer->add($this->columnConfig->getFullHeaderItems());

    foreach($iterator as $item)
    {
      $rowDataBuffer->add($item);
    }

    $rowDataBuffer->raiseEventOnFull();
  }

  protected function createIterator()
  {
    $criteria = $this->exportCriteria;
    $headerItems = $this->columnConfig->getProductsHeaderItems();
    $criteria->select = array_map(function (HeaderItem $headerItem) {
      return $headerItem->getFieldName();
    }, $headerItems);

    $iterator = $this->productRepository->createIterator($criteria, 500);

    $iterator->attachEventHandler('onFetchData', function (\CEvent $event) use($headerItems) {
      /** @var \SqlIterator $sqlIterator */
      $sqlIterator = $event->sender;
      $productsData = $sqlIterator->getDataProvider()->getData();
      $rowsList = [];
      $this->createRows($rowsList, $headerItems, $productsData);
      $productIdList = array_keys(Arr::indexBy($productsData, 'id'));
      $this->setAssignmentsData($productIdList, $rowsList);
      $this->satParametersData($productIdList, $rowsList);

     foreach($rowsList as $key => $row)
      {
        $this->normalizeRow($rowsList[$key]);
        $this->setRelatedValue($rowsList[$key]);
      }

      $sqlIterator->customData = $rowsList;
    });


    foreach($iterator as $item)
    {
     yield $iterator->customData[$item['id']];
    }
    //$iterator->walk();

/*    $rowsList = [];

    $productIdList = $this->setProductsData($rowsList);
    $this->setAssignmentsData($productIdList, $rowsList);
    $this->satParametersData($productIdList, $rowsList);

    foreach($rowsList as $row)
    {
      $this->normalizeRew($row);
      $this->setRelatedValue($row);
      yield $row;
    }

    return $iterator;*/
  }

  protected function normalizeRow(&$row)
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
    //$criteria->limit = 30;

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

/*     array_map(function (HeaderItem $headerItem) {
      return $headerItem->getFieldName();
    }, $headerItems);*/

    $daoStructure = new \DaoAssignment();
    $criteria = new CDbCriteria();
    $criteria->select = array_merge(['product_id'], $filedList);
    $criteria->addInCondition('product_id', $productIdList);
    $criteria->compare('default_select', 1);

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

  protected function satParametersData($productIdList, &$rowsList)
  {
    if( !($headerItems = $this->columnConfig->getParametersHeaderItems()) )
      return [];

    $parameterNameIdList = array_map(function (HeaderItem $headerItem) {
      return $headerItem->getFieldName();
    }, $headerItems);

    $gropedParametersList = $this->parameterRepository->getParametersForExport($parameterNameIdList, $productIdList);

    array_walk($rowsList, function (&$row, $productId) use ($headerItems, $gropedParametersList) {
      if(!($productParams = Arr::get($gropedParametersList, $productId)))
        return;

      array_walk($headerItems, function (HeaderItem $headerItem) use(&$row, $productParams) {

        //проеверить есть ли символ разделителя в значениях исли есть, выдать ошибку или предупрежление в лог
        if($valueList = Arr::get($productParams, $headerItem->getFieldName()))
          $row[$headerItem->getColumnIndex()] = implode($headerItem->getDelimiter(), $valueList);

      });
    });
  }

  protected function setRelatedValue(array &$row)
  {
    $headerItems = $this->columnConfig->getFullHeaderItems();

    array_walk($headerItems, function (HeaderItem $headerItem) use(&$row) {

      if(!$relatedField = $headerItem->getRelatedField($headerItem->getFieldName()))
        return;

      $row[$headerItem->getColumnIndex()] = $relatedField->getValue($row[$headerItem->getColumnIndex()]);
    });
  }
}