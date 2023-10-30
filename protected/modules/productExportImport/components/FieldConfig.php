<?php

namespace argilla\modules\productExportImport\components;

use argilla\modules\productExportImport\entity\RelatedField;
use argilla\modules\productExportImport\entity\HeaderItem;
use Arr;
use ReflectionClass;
use RuntimeException;
use Yii;

use argilla\modules\productExportImport\repositories\ParameterOfferRepository;

class FieldConfig extends ColumnConfig
{
    
  protected $exportConfig;

  public function __construct()
  {
      parent::__construct();

  }

  public function getFullFilters()
  {
    static $mergedFields;

    if(!isset($mergedFields))
    {
      $productFields = $this->getProductsFields();
      $offerFields=[];
      if(!$this->only_products) {
          $offerFields = $this->getOffersFields();
      }
        
      $assignmentFields = $this->getAssignmentsFields();
      //$parameterFields = $this->getParametersFields();

      /** @var HeaderItem[] $mergedFields */
        
      $mergedFields = array_merge($offerFields,$assignmentFields,$productFields/*,$parameterFields*/);
      //var_dump($mergedFields);
        
      $uniqFields = [];

      array_walk($mergedFields, function (HeaderItem $headerItem) use (&$uniqFields) {
          $uniqFields[$headerItem->getFieldName()] = $headerItem;
      });
        
      $mergedFields=$uniqFields; 
    }

    return $mergedFields;
  }
    
  public function initHeaders($fieldList)
  {
      $headers=[];
      
      
      /*
      array_walk($fieldList, function (HeaderItem $headerItem) use (&$headers) {
          
          $headers[$headerItem->getFieldName()]=$headerItem;
      });
      
      array_walk($this->getFullFilters(), function (HeaderItem $headerItem) use (&$headers) {
          
          $headers[$headerItem->getFieldName()]=$headerItem;
      });
      
      */
      
      return $fieldList;
  }
    

  protected function getTableFields($tableName, $config)
  {
    $filterList = Arr::get($config, 'filter_fields', []);
    $includeList = Arr::get($config, 'include_fields', []);
    $excludeList = Arr::get($config, 'exclude_fields', []);
      
    $filteredFields = array_filter($this->schema->getTable('{{'.$tableName.'}}')->getColumnNames(), function ($item) use ($excludeList) {
      return !in_array($item, $excludeList);
    });
      
    if(!empty($includeList)) {
        $filteredFields = array_filter($this->schema->getTable('{{'.$tableName.'}}')->getColumnNames(), function ($item) use ($includeList) {
          return in_array($item, $includeList);
        });
    }
      
    $filteredFields = array_filter($filteredFields, function ($item) use ($filterList) {
      return in_array($item, $filterList);
    });
      
    return array_map(function ($item) {
      return new HeaderItem($item, $tableName, '');
    }, $filteredFields);

  }
    
}