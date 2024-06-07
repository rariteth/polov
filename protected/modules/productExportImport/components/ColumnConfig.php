<?php

namespace argilla\modules\productExportImport\components;

use argilla\modules\productExportImport\entity\RelatedField;
use argilla\modules\productExportImport\entity\HeaderItem;
use argilla\modules\productExportImport\repositories\ParameterRepository;
use Arr;
use ReflectionClass;
use RuntimeException;
use Yii;

class ColumnConfig
{
  public $only_products=false;
    
  public $only_sections=false;
    
  protected $schema;
    
  protected $columnCriteria;

  protected $moduleConfig;

  protected $sectionsConfig;

  protected $parameterRepository;

  protected $newParameterHeaderItems = [];

  protected $events = [];

  public function __construct()
  {
    $this->schema = Yii::app()->db->schema;
    $this->moduleConfig = Yii::app()->getModule('productExportImport')->getConfig();
    $this->sectionsConfig = $this->moduleConfig->getProperty("sections");
    $this->parameterRepository = new ParameterRepository();
    $this->setEventsHandlers();
  }
    
  public function setColumnCriteria($fieldList)
  {
      
    if(!empty($fieldList)&& !$this->only_products && !isset($fieldList['product_id'])) $fieldList['product_id']='product_id';
      
    return $this->columnCriteria=$fieldList;
  }
    

  public function getFullHeaderItems()
  {
    static $mergedFields;

    if(!isset($mergedFields))
    {
      $productFields = $this->getProductsFields();
      $offerFields=[];
      if(!$this->only_products) $offerFields = $this->getOffersFields();
        
      $assignmentFields = $this->getAssignmentsFields();
      $parameterFields = $this->getParametersFields();

      /** @var HeaderItem[] $mergedFields */
      $mergedFields = [Arr::cut($productFields, 0)];
        
      $mergedFields = array_merge($mergedFields,$offerFields,$assignmentFields,$productFields,$parameterFields);
      //var_dump($mergedFields);
        
      foreach($mergedFields as $columnIndex => $field)
      {
        $field->initHeader($columnIndex, $field->getFieldName());
      }
    }

    return array_merge($mergedFields, $this->newParameterHeaderItems);
  }

  public function getProductsHeaderItems()
  {
    return $this->filterHeaderItemsByTable('product')+($this->only_products?[]:$this->filterHeaderItemsByTable('product_offer'));
  }
    
  public function getOffersHeaderItems()
  {
    return $this->filterHeaderItemsByTable('product_offer');
  }
    

  public function getAssignmentsHeaderItems()
  {
    return $this->filterHeaderItemsByTable('product_assignment');
  }

  public function getParametersHeaderItems()
  {
    return $this->filterHeaderItemsByTable('product_param_name');
  }

  public function validateUniqueFields()
  {
    $usedFields = [];
    
    array_walk($this->getFullHeaderItems(), function (HeaderItem $headerItem) use (&$usedFields) {
      $usedFields[$headerItem->getLabel()] = !isset($usedFields[$headerItem->getLabel()]) ? 1 : $usedFields[$headerItem->getLabel()] + 1;
    });
    
    $notUnique = array_filter($usedFields, function ($value){
      return $value > 1;
    });

    if( $notUnique ) throw new RuntimeException('Ошибка работы экспорта/импорта, в системе найдены не уникальные поля: '.implode(', ', array_keys($notUnique)));
  }

  protected function filterHeaderItemsByTable($table)
  {
    return array_filter($this->getFullHeaderItems(), function (HeaderItem $headerItem) use($table) {
      return $headerItem->getTable() == $table || $headerItem->getFieldName() == 'images'/* && $headerItem->getTable() == 'product_img'*/;
    });
  }

  protected function getProductsFields()
  {
    $table = 'product';

    $columns = $this->getTableFields($table, $this->sectionsConfig[$table]);

    Yii::import('backend.modules.product.models.BProduct');
    $this->setLabelByActiveRecordModel(\BProduct::class, $columns);

    if(!$this->columnCriteria || in_array('images',$this->columnCriteria)) {
        $columns[] = new HeaderItem('images', 'product_img', 'Изображения');
    }

    if($this->sectionsConfig[$table]['enabled'])
      return $columns;
    else
      return [reset($columns)];
  }
    
  protected function getOffersFields()
  {
    $table = 'product_offer';

    $columns = $this->getTableFields($table, $this->sectionsConfig[$table]);
      
    Yii::import('backend.modules.product.modules.offer.models.BOffer');
    $this->setLabelByActiveRecordModel(\BOffer::class, $columns);

    if($this->sectionsConfig[$table]['enabled'])
      return $columns;
    else
      return [reset($columns)];
  }

  protected function getAssignmentsFields()
  {
    $table = 'product_assignment';

    if( !$this->sectionsConfig[$table]['enabled'] )
      return [];

    $headerItems = $this->getTableFields($table, $this->sectionsConfig[$table]);

    $labelList = \ProductModuleConfig::getInstance()->getStructureLabels();
    array_walk($headerItems, function (HeaderItem $headerItem) use($labelList) {
      if($labelList = Arr::get($labelList, \AssignmentHelper::fieldToType($headerItem->getFieldName()), []))
        $headerItem->setLabel($labelList[0]);
    });

    return $headerItems;
  }

  protected function getParametersFields()
  {
    $table = 'product_param_name';

    if( !$this->sectionsConfig[$table]['enabled'] )
      return [];

    return $this->getParameterFields($table, $this->sectionsConfig[$table]);
  }

  protected function getTableFields($tableName, $config)
  {
    $includeList = Arr::get($config, 'include_fields', []);
    $excludeList = Arr::get($config, 'exclude_fields', []);
    $relatedFields = Arr::get($config, 'related_fields', []);
    $formattersList = Arr::get($config, 'formatters', []);
    $fieldsOptions = Arr::get($config, 'fields_options', []);

    $filteredFields = array_filter($this->schema->getTable('{{'.$tableName.'}}')->getColumnNames(), function ($item) use ($excludeList) {
      return !in_array($item, $excludeList);
    });
      
    if(!empty($includeList)) {
        
        $filteredFields = array_filter($this->schema->getTable('{{'.$tableName.'}}')->getColumnNames(), function ($item) use ($includeList) {
          return in_array($item, $includeList);
        });
    }
      
    $columnCriteria=$this->columnCriteria;
      
    if($columnCriteria)

      $filteredFields = array_filter($filteredFields, function ($item) use ($columnCriteria) {
         if($item=='id' || $item=='product_id') return true;

         return isset($columnCriteria[$item]);
      });
      
    return array_map(function ($item) use($tableName, $relatedFields, $formattersList, $fieldsOptions) {
      $headerItem = new HeaderItem($item, $tableName, '');
      $headerItem->setOptions(Arr::get($fieldsOptions, $item, []));

      array_walk($relatedFields, function ($relatedFieldData, $fieldName) use($headerItem) {
        $headerItem->addRelatedField(new RelatedField($fieldName, $relatedFieldData['table'], Arr::get($relatedFieldData, 'allow_add_new')));
      });

      array_walk($formattersList, function (string $formatterClass) use($headerItem) {
        $headerItem->addFormatter($this->createClass($formatterClass));
      });
      return $headerItem;
    }, $filteredFields);
  }

  protected function getParameterFields($tableName, $config)
  {
    $parameterNamesList = $this->parameterRepository->getParametersNameList();

    $excludeParametersIdList = Arr::get($config, 'exclude_parameters', []);
    $fieldsOptions = Arr::get($config, 'fields_options', []);
    $defaultVariantsDelimiter = Arr::get($config, 'default_variants_delimiter', ";");
    /*  
    $filteredFields = array_filter($parameterNamesList, function ($item) use ($excludeParametersIdList) {
      return !in_array($item, $excludeParametersIdList);
    });
    */
    $filteredFields = array_filter($parameterNamesList, function ($item) use ($excludeParametersIdList) {
      return !in_array($item['id'], $excludeParametersIdList);
    });

    $columnCriteria=$this->columnCriteria;
      
    if($columnCriteria)

      $filteredFields = array_filter($filteredFields, function ($item) use ($columnCriteria) {
          
         return isset($columnCriteria[$item]);
      });
      
    return array_map(function ($item) use($tableName, $defaultVariantsDelimiter, $fieldsOptions) {
      $options = Arr::get($fieldsOptions, $item, []);
      $delimiter = Arr::get($options, "variants_delimiter", $defaultVariantsDelimiter);
      $name = $item['name'];

      return $this->createParameterHeaderItem($item['id'], $tableName, $name, $delimiter, $item['type']);
    }, $filteredFields);
  }

  public function addNewParameterHeaderItem($label)
  {
    $table = 'product_param_name';
    $defaultVariantsDelimiter = Arr::get($this->sectionsConfig[$table], 'default_valiant_delimiter', ",");
    $this->newParameterHeaderItems[] = $this->createParameterHeaderItem(null, $table, $label, $defaultVariantsDelimiter);
  }

  protected function createParameterHeaderItem($fieldName, $tableName, $label, $delimiter, $type = 'text')
  {
    $headerItem = new HeaderItem($fieldName, $tableName, $label);
    $headerItem->setDelimiter($delimiter);
    $headerItem->setType($type);

    return $headerItem;
  }

  protected function createClass($className)
  {
    static $classList;

    if( !isset($classList[$className]) )
    {
      $classList[$className] = new $className;
    }

    return $classList[$className];
  }

  protected function setLabelByActiveRecordModel($className, $headerItems)
  {
    $reflectionClass = new ReflectionClass($className);
    /** @var \CActiveRecord $instance */
    $instance = $reflectionClass->newInstanceWithoutConstructor();

    array_walk($headerItems, function (HeaderItem $headerItem) use($instance) {
      $headerItem->setLabel($instance->getAttributeLabel($headerItem->getFieldName()));
    });

  }

  protected function setEventsHandlers()
  {
    $this->events = $this->moduleConfig->getProperty("events", []);
  }

  /**
   * @return array
   */
  public function getEvens(): array
  {
    return $this->events;
  }
}