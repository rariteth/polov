<?php

namespace argilla\modules\productExportImport\formatters;

use argilla\modules\productExportImport\entity\Row;
use argilla\modules\productExportImport\components\StructureTreeManager;
use argilla\core\logger\ILogger;
use argilla\core\logger\Logger;


class SectionsRowFormatter implements RowFormatterInterface
{
  protected $structureManager;

  public function __construct()
  {
    $this->structureManager = StructureTreeManager::getInstance();
  }

  public function formatRow(Row $row)
  {
    $data = $row->getRowList()->getFilteredRow($row, 'product_assignment');
    $data2 = $row->getRowList()->getFilteredRow($row, 'product');
  
    $valueRaw=trim($data['section_id']->getValueRaw());
    $productId=$data2['id']->getValueRaw();
      
    if(strpos($valueRaw,',')!==false) $sectionsList=explode(',',$valueRaw);
      else $sectionsList=[$valueRaw];
      
    array_walk($sectionsList, function (&$sectionId) {
      $sectionId=trim($sectionId);
    });
      
    $sectionsList=array_unique($sectionsList);  

    //валидация списка разделов
    $sectionsIdListData = $this->structureManager->getSectionsListData();

    $sectionsListValidated=array_values(array_diff($sectionsList,array_diff($sectionsList,$sectionsIdListData))); 
    //var_dump($sectionsListValidated);

    $logger = new Logger('import_from_csv.log');
    if(empty($sectionsListValidated)){
        $logger->warning('Пустой список идентификаторов разделов в продукте #'.$productId.'. Существующие привязки разделов продукта сохранены.');
    }  

    $errors=array_diff($sectionsList,$sectionsListValidated);

    if(!empty($errors) && strlen($valueRaw)){
        $logger->warning('Корректный шаблон: цифровые значения идентификаторов разделов через запятую. Идентификаторы разделов выведены в дереве структуры разделов на страницах продуктов в админке.');
        $logger->warning('Пропущенные некорректные значения идентификаторов разделов в продукте #'.$productId.': "'.join('", "',$errors).'".');
    }  
      
    $data['section_id']->setFormattedValue($sectionsListValidated);
  }

}