<?php

namespace argilla\modules\productExportImport;

use argilla\core\buffer\Buffer;
use argilla\core\csv\CsvBuilder;
use argilla\core\csv\CsvConfig;
use argilla\core\csv\CsvStreamIterator;
use argilla\core\csv\reader\CsvReaderConfig;
use argilla\modules\productExportImport\components\product\ProductImport;
use argilla\modules\productExportImport\entity\HeaderItem;
use Arr;
use GlobalConfig;

class ProductExportImportService
{
  protected $schema;

  protected $config;

  public function __construct()
  {
    $this->schema = \Yii::app()->db->schema;
    $this->config = \Yii::app()->getModule('productExportImport')->getConfig();
  }

  public function export()
  {
    $header = $this->createHeader();
    $iterator = $this->createIterator();
    $this->createCsv($header, $iterator);
  }

  public function import()
  {
    $import = new ProductImport();
    $import->run($this->getCsvConfig());
/*    $iterator = new CsvStreamIterator($this->getCsvConfig());

    $lineCounter = 0;
    foreach($iterator as $item)
    {
      if($lineCounter==0)
      {
        $header = $item;
      }

      $lineCounter++;
    }*/

  }

  protected function getCsvConfig()
  {
    return (new CsvConfig())
      ->setFilePath($this->getImportFilePath())
      ->setDelimiter(";");
  }

  protected function createCsv($header, $iterator)
  {
    $csvBuilder = new CsvBuilder($this->getCsvConfig());
    $csvBuilder->create();

    $rowDataBuffer = new Buffer(100);
    $rowDataBuffer->setOnFullEventHandler(function ($data) use ($csvBuilder) {
      $csvBuilder->writePartData($data);
    });

    $rowDataBuffer->add($header);

    foreach($iterator as $item)
    {
      $rowDataBuffer->add($item);
    }

    $rowDataBuffer->raiseEventOnFull();

  }

  protected function createIterator()
  {
    $daoProduct = new \DaoProduct();
    $criteria = new \CDbCriteria();
    $criteria->limit = 20;

    $data = $daoProduct->getProductsByCriteria($criteria);

    foreach($data as $datum)
    {
      yield $datum;
    }
  }

  public function getImportFilePath()
  {
    return GlobalConfig::instance()->rootPath.'/f/csv/'.\Yii::app()->controller->getId().'.csv';
  }

  public function createHeader()
  {
    $productFields = $this->getTableFields('product');
    $assignmentFields = $this->getTableFields('product_assignment');
    $parameterFields = $this->getParameterFields();

    $mergedFields = [Arr::cut($productFields, 0)];
    $mergedFields = array_merge($mergedFields, $assignmentFields, $productFields, $parameterFields);

    return $mergedFields;
  }

  protected function getTableFields($tableName)
  {
    $exclude = $this->config->getProperty('fields_exclude', [$tableName => []])[$tableName];

    $filteredFields = array_filter($this->schema->getTable('{{'.$tableName.'}}')->getColumnNames(), function ($item) use ($exclude) {
      return !in_array($item, $exclude);
    });

    return array_map(function ($item) use($tableName) {
      return new HeaderItem($item, $tableName, '');
    }, $filteredFields);
  }

  protected function getParameterFields()
  {
    $daoParameter  = new \DaoParameter();
    $criteria = new \CDbCriteria();
    $criteria->addCondition('parent > 1');
    $criteria->addCondition('visible = 1');
    $criteria->order = 'IF(position=0, 1, 0), position ASC';
    $parameterNames = $daoParameter->getParametersNameByCriteria($criteria);

    $tableName = 'product_param_name';
    $exclude = $this->config->getProperty('fields_exclude', [$tableName => []])[$tableName];

    $filteredFields = array_filter($parameterNames, function ($item) use ($exclude) {
      return !in_array($item, $exclude);
    });

    return array_map(function ($item) use($tableName) {
      return new HeaderItem($item['id'], $tableName, $item['name']);
    }, $filteredFields);
  }
}