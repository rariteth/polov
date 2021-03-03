<?php

namespace argilla\modules\productExportImport\components;

use argilla\modules\productExportImport\components\data\RelatedField;
use argilla\modules\productExportImport\entity\HeaderItem;
use argilla\modules\productExportImport\repositories\ParameterRepository;
use Arr;
use Yii;

class ColumnConfig
{
  protected $schema;

  protected $sectionsConfig;

  protected $parameterRepository;

  protected $newParameterHeaderItems = [];

  public function __construct()
  {
    $this->schema = Yii::app()->db->schema;
    $moduleConfig = Yii::app()->getModule('productExportImport')->getConfig();
    $this->sectionsConfig = $moduleConfig->getProperty("sections");
    $this->parameterRepository = new ParameterRepository();
  }

  public function getFullHeaderItems()
  {
    static $mergedFields;

    if(!isset($mergedFields))
    {
      $productFields = $this->getProductsFields();
      $assignmentFields = $this->getAssignmentsFields();
      $parameterFields = $this->getParametersFields();

      /** @var HeaderItem[] $mergedFields */
      $mergedFields = [Arr::cut($productFields, 0)];
      $mergedFields = array_merge($mergedFields, $assignmentFields, $productFields, $parameterFields);

      foreach($mergedFields as $columnIndex => $field)
      {
        $field->initHeader($columnIndex, $field->getFieldName());
      }
    }

    return array_merge($mergedFields, $this->newParameterHeaderItems);
  }

  public function getProductsHeaderItems()
  {
    return $this->filterHeaderItemsByTable('product');
  }

  public function getAssignmentsHeaderItems()
  {
    return $this->filterHeaderItemsByTable('product_assignment');
  }

  public function getParametersHeaderItems()
  {
    return $this->filterHeaderItemsByTable('product_param_name');
  }

  protected function filterHeaderItemsByTable($table)
  {
    return array_filter($this->getFullHeaderItems(), function (HeaderItem $headerItem) use($table) {
      return $headerItem->getTable() == $table;
    });
  }

  protected function getProductsFields()
  {
    $table = 'product';

    $columns = $this->getTableFields($table, $this->sectionsConfig[$table]);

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

    return $this->getTableFields($table, $this->sectionsConfig[$table]);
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
    $excludeList = Arr::get($config, 'exclude_fields', []);
    $relatedFields = Arr::get($config, 'related_fields', []);
    $formattersList = Arr::get($config, 'formatters', []);
    $fieldsOptions = Arr::get($config, 'fields_options', []);

    $filteredFields = array_filter($this->schema->getTable('{{'.$tableName.'}}')->getColumnNames(), function ($item) use ($excludeList) {
      return !in_array($item, $excludeList);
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

    $filteredFields = array_filter($parameterNamesList, function ($item) use ($excludeParametersIdList) {
      return !in_array($item, $excludeParametersIdList);
    });

    $nameUniqueControl = [];

    return array_map(function ($item) use($tableName, $defaultVariantsDelimiter, $fieldsOptions, &$nameUniqueControl) {
      $options = Arr::get($fieldsOptions, $item, []);
      $delimiter = Arr::get($options, "variants_delimiter", $defaultVariantsDelimiter);
      $name = $item['name'];
      if(isset($nameUniqueControl[$name]))
        $name .= $item['id'];
      $nameUniqueControl[$name] = $name;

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
}