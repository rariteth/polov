<?php

namespace argilla\modules\productExportImport\components;

use argilla\modules\productExportImport\entity\RelatedField;
use argilla\modules\productExportImport\entity\HeaderItem;
use Arr;
use ReflectionClass;
use RuntimeException;
use Yii;

use argilla\modules\productExportImport\repositories\ParameterOfferRepository;

class ColumnConfigOffer extends ColumnConfig
{

  public function __construct()
  {
      parent::__construct();
      $this->parameterOfferRepository = new ParameterOfferRepository();

  }

  public function getFullHeaderItems()
  {
    static $mergedFields;

    if(!isset($mergedFields))
    {
      $offerFields = $this->getOffersFields();
        
      $parameterFields = $this->getParametersFields();

      /** @var HeaderItem[] $mergedFields */
      $mergedFields = [Arr::cut($offerFields, 0)];
        
      $mergedFields = array_merge($mergedFields,$offerFields,$parameterFields);
      //var_dump($mergedFields);
        
      foreach($mergedFields as $columnIndex => $field)
      {
        $field->initHeader($columnIndex, $field->getFieldName());
      }
    }

    return array_merge($mergedFields, $this->newParameterHeaderItems);
  }
    
  public function getOffersHeaderItems()
  {
    return $this->filterHeaderItemsByTable('product_offer');
  }
    
  protected function filterHeaderItemsByTable($table)
  {
    return array_filter($this->getFullHeaderItems(), function (HeaderItem $headerItem) use($table) {
      return $headerItem->getTable() == $table;
    });
  }
    
  protected function getParametersFields()
  {
    $table = 'product_param_name';

    if( !$this->sectionsConfig[$table]['enabled'] )
      return [];

    return $this->getParameterFields($table, $this->sectionsConfig[$table]);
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

  public function addNewParameterHeaderItem($label)
  {
      /**/
  }
    
  protected function getParameterFields($tableName, $config)
  {
    $parameterNamesList = $this->parameterOfferRepository->getParametersNameList();

    $excludeParametersIdList = Arr::get($config, 'exclude_parameters', []);
    $fieldsOptions = Arr::get($config, 'fields_options', []);
    $defaultVariantsDelimiter = Arr::get($config, 'default_variants_delimiter', ";");

    $filteredFields = array_filter($parameterNamesList, function ($item) use ($excludeParametersIdList) {
      return !in_array($item['id'], $excludeParametersIdList);
    });

    return array_map(function ($item) use($tableName, $defaultVariantsDelimiter, $fieldsOptions) {
      $options = Arr::get($fieldsOptions, $item, []);
      $delimiter = Arr::get($options, "variants_delimiter", $defaultVariantsDelimiter);
      $name = $item['name'];

      return $this->createParameterHeaderItem($item['id'], $tableName, $name, $delimiter, $item['type']);
    }, $filteredFields);
  }
    
}