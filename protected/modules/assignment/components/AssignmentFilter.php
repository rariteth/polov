<?php

namespace argilla\modules\assignment\components;

use AssignmentHelper;
use Exception, ProductModuleConfig;
use CDbCriteria;
use Arr, Yii;
use StructureTree;

Yii::import('backend.modules.product.ProductModuleConfig');
Yii::import('backend.components.StructureTree');

class AssignmentFilter
{
  private $structure = [];

  private $valueListByGroups = [];

  private $valueList = [];

  private $tablePrefix = 't';

  private $labelAttributes = [];

  private $structureTree;

  public function __construct($structure, $labelAttributes = [])
  {
    $this->structure = $structure;
    $this->labelAttributes = $labelAttributes;
    if( empty($this->labelAttributes) )
    {
      foreach($this->structure as $element)
      {
        $this->labelAttributes[$element] = ProductModuleConfig::getInstance()->getLabel($element);
      }
    }
  }

  public function createGroup($groupName, $structure, $parameters = [])
  {
    $values = Arr::get($parameters, $groupName, []);

    foreach($structure as $field)
    {
/*      if( isset($field[$treeChain]) )
        continue;*/

      if( !is_null($value = Arr::get($values, $field)) )
        $this->valueListByGroups[$groupName][$field] = $value;
    }

    return $this->createColumn($structure, $groupName);
  }

  /**
   * @param $structure
   * @param null $prefixName
   * @param bool $filter
   *
   * @return array
   * @throws Exception
   */
  public function createColumn($structure, $prefixName = null , $filter = true)
  {
    $column = [
      'class' => AssignmentStructureColumn::class,
      'structure' => $structure,
    ];

    if( !empty($filter) )
    {
      if( $filter == true )
        $column['filter'] = $this->renderFilter($structure, $prefixName);
      else
        $column['filter'] = $filter;
    }

    return $column;
  }

  public function setValues($values)
  {
    $this->valueList = [];

    $treeChain = ProductModuleConfig::getInstance()->getStructureChain();

    // Проставляем только элементы дерева
    foreach($this->structure as $field)
    {
      if( !isset($treeChain[$field]) )
        continue;

      if( !is_null($value = Arr::get($values, $field)) )
        $this->valueList[$field] = $value;
    }

    $this->getTree()->fixSelectedList($this->valueList);

    // Проставляем не элементы дерева
    foreach($this->structure as $field)
    {
      if( isset($field[$treeChain]) )
        continue;

      if( !is_null($value = Arr::get($values, $field)) )
        $this->valueList[$field] = $value;
    }
  }

  /**
   * @return CDbCriteria
   */
  public function getAssignmentCriteria()
  {
    $criteria = new CDbCriteria();

    $valueList = $this->valueList;
    foreach($this->valueListByGroups as $groupValueList)
    {
      $valueList = array_merge($valueList, $groupValueList);
    }

    $this->setAssignmentCondition($criteria, $valueList);

    return $criteria;
  }

  /**
   * @param $structure
   * @param $namePrefix
   *
   * @return string
   * @throws Exception
   */
  protected function renderFilter($structure, $namePrefix = null)
  {
    $valueList = [];
    if( is_null($namePrefix) )
    {
      $namePrefix = \CHtml::modelName(\Utils::getBaseName(get_class($this)));
      $valueList = $this->valueList;
    }
    else
    {
      $valueList = Arr::get($this->valueListByGroups, $namePrefix, []);
    }
    $filterHtml = \Yii::app()->controller->widget(AssignmentFilterWidget::class, [
      'structure' => $structure,
      'structureLabels' => $this->getStructureLabels($structure),
      'namePrefix' => $namePrefix,
      'valueList' => $valueList,
      'labelAttributes' => $this->labelAttributes
    ], true);

    return $filterHtml;
  }

  /**
   * @return StructureTree
   */
  private function getTree()
  {
    if( !isset($this->structureTree) )
    {
      $this->structureTree = new StructureTree($this->structure);
    }

    return $this->structureTree;
  }

  private function setAssignmentCondition(CDbCriteria $criteria, $valueList, $operator = 'AND')
  {
    $conditionColumn = [];
    foreach($valueList as $element => $value)
    {
      //if( empty($value) )
      //break;

      if( empty($value) && $value != '0' )
        continue;

      $field = AssignmentHelper::typeToField($element);
      $conditionColumn["{$this->tablePrefix}.{$field}"] = $value;
    }

    if( !empty($conditionColumn) )
      $criteria->addColumnCondition($conditionColumn, 'AND', $operator);
    //else
    // $criteria->addCondition(' 0 ');
  }

  private function getStructureLabels($structureList)
  {
    if( count($structureList) == 1 )
      $structureData = $this->getNotTreeStructureLabels(Arr::reset($structureList));
    else
      $structureData = $this->getTree()->getChainLabels($this->valueList);

    return $structureData;
  }

  private function getNotTreeStructureLabels($structure)
  {
    $dao = new \DaoAssignment();
    $data = $dao->getStructureElements(AssignmentHelper::fieldToTableName($structure), []);

    $list = [];
    foreach($data as $datum)
    {
      $list[$datum['id']] = $datum['name'];
    }

    return [$structure => $list];
  }
}