<?php

namespace argilla\modules\productExportImport\components;

use argilla\core\traits\Singleton;
use argilla\modules\productExportImport\entity\Cell;
use Arr;
use StructureTree, StructureList, ProductModuleConfig;
use Yii;

Yii::import('backend.modules.product.ProductModuleConfig');
Yii::import('backend.components.StructureTree');
Yii::import('backend.components.StructureList');


/**
 * Class StructureTreeManager
 *  @method static self getInstance()
 */
class StructureTreeManager
{
  use Singleton;

  /**
   * @param Cell[] $cellArray
   */
  public function formatCellArray(array $cellArray)
  {
      
    $structureChains = $this->getStructureChains();
    
    $structureTreeDataList = $this->getStructureTreeData();
      
    $structureListDataList = $this->getStructureListData(); 

    foreach($structureChains as $chainName => $structureList)
    {
        $badStructure=false;  
        $structureTreeData = $structureTreeDataList[$chainName];
        $structureListData = $structureListDataList[$chainName];
        
        //var_dump($structureListData);  

      $arrayForIndex = [];
      foreach($structureList as $structureElement)
      {
          
        $fieldName = \AssignmentHelper::typeToField($structureElement);
          
          
        if(!isset($cellArray[$fieldName])) { 
            
            $badStructure=true;
            continue;
        } 
            
        if(!$badStructure) {

            $arrayForIndex[] = mb_strtolower(trim($cellArray[$fieldName]->getValueRaw())); // getFormattedValue() использовать нельзя, потому что он заменяется на id, а в индекс идет текст

            if( !($element = Arr::get($structureTreeData, $this->createIndex($arrayForIndex))) )
              break;

            $cellArray[$fieldName]->setFormattedValue($element['id']);

        } else {
            if(!$cellArray[$fieldName]->getValueRaw()) continue;

            $cellArray[$fieldName]->setFormattedValue('/bad_structure/');

            $element=array_values(array_filter($structureListData[$structureElement], function($item) use($cellArray,$fieldName) {

                return $item['name']==$cellArray[$fieldName]->getValueRaw();
            }))[0];

            if(!empty($element['id'])) $cellArray[$fieldName]->setFormattedValue($element['id']);
        }
      }
    }
  }

  public function getStructureChains(): array
  {
    static $chins;

    if(!isset($chins))
    {
      $chins = ProductModuleConfig::getInstance()->getStructureChains();
    }
    return $chins;
  }

  public function groupCellArrayByChains(array $cellArray): array
  {
    $groupedDataByChains = [];
    foreach($this->getStructureChains() as $chainName => $chain)
    {
      foreach($chain as $element)
      {
        $fieldName = \AssignmentHelper::typeToField($element);
        if( !($cell = \Arr::get($cellArray, $fieldName)) )
          continue;

        $groupedDataByChains[$chainName][$element] = $cell;
      }
    }

    return $groupedDataByChains;
  }

  public function resetTree()
  {
    $this->getStructureTreeData(true);
  }

  /**
   * @param Cell[] $cellsArray
   */
  public function extractTreeAssignmentDataList($cellsArray)
  {
    $structureTreeDataList = [];

    foreach(ProductModuleConfig::getInstance()->getStructureDeclaration() as $child => $parent)
    {
      $src = Arr::get($cellsArray, $child);
      $dst = Arr::get($cellsArray, $parent);

      if( !$src || !$dst )
        continue;

      $structureTreeDataList[] = [
        'src' => $child,
        'src_id' => $src->getFormattedValue(),
        'dst' => $parent,
        'dst_id' => $dst->getFormattedValue()
      ];
    }

    return $structureTreeDataList;
  }

  public function getSectionsListData()
  {
    static $sectionsIdListData;

    if(!isset($sectionsListData))
    {
       $sectionsIdListData=[]; 
        
       $sectionsListData = array_shift($this->getStructureListData())['section'];
        
       foreach($sectionsListData as $list) $sectionsIdListData[]=$list['id'];
    }

    return $sectionsIdListData;
  }
        
    
  /**
   * @param Cell[] $data
   * @param bool $refresh
   *
   * @return array|mixed
   */
  protected function getStructureListData($refresh = false)
  {
    static $structureListData;

    if(!isset($structureListData)||$refresh)
    {
      $structureListData = $this->getStructureList();
    }

    return $structureListData;
  }
    
    
  /**
   * @param Cell[] $data
   * @param bool $refresh
   *
   * @return array|mixed
   */
  protected function getStructureTreeData($refresh = false)
  {
    static $structureTreeData;

    if(!isset($structureTreeData)||$refresh)
    {
      $treeList = $this->getStructureTreeList();
      $indexedByNameList = [];
      foreach($treeList as $treeName => $tree)
      {
        $indexedByName = [];
        foreach($tree as $item)
        {
          $index = mb_strtolower($item['text']);
          $indexedByName[$index] = $item;
          $this->setChildren($indexedByName, $index, $item['children']);
        }
        $indexedByNameList[$treeName] = $indexedByName;
      }

      $structureTreeData = $indexedByNameList;
    }

    return $structureTreeData;
  }

  protected function setChildren(&$dataList, $baseIndex, $itemList)
  {
    foreach($itemList as $item)
    {
      $index = $baseIndex.'|->|'.mb_strtolower($item['text']);
      $dataList[$index] = $item;
      $this->setChildren($indexedByName, $index, $item['children']);
    }
  }

  protected function getStructureTreeList()
  {
    $structureChains = $this->getStructureChains();

    $structureTreeList = [];
    foreach($structureChains as $chainName => $chain)
    {
      $assignmentTree = new StructureTree($chain);
      $structureTreeList[$chainName] = $assignmentTree->getTree();
    }

    return $structureTreeList;
  }

    
  protected function getStructureList()
  {
    $structureChains = $this->getStructureChains();

    $structureList = [];
    foreach($structureChains as $chainName => $chain)
    {
      $assignment = new StructureList($chain);
      $structureList[$chainName] = $assignment->getList();
    }

    return $structureList;
  }

  protected function createIndex($list)
  {
    return implode('|->|', $list);
  }
}