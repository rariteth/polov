<?php
class ParameterFilter
{
  private $structure = [];

  private $valueList = [];

  private $common = false;

  private $tablePrefix = 'assignment';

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

  /**
   * @return array
   * @throws Exception
   */
  public function createColumn()
  {
    return [
      'class' => ParameterStructureColumn::class,
      'structure' => $this->structure,
      'filter' => $this->renderFilter()
    ];
  }

  public function setValues($values)
  {
    $this->common = boolval(Arr::cut($values, 'common', false));

    foreach($this->structure as $field)
    {
      if( !is_null($value = Arr::get($values, $field)) )
        $this->valueList[$field] = $value;
    }

    $this->getTree()->fixSelectedList($this->valueList);
  }

  /**
   * @return CDbCriteria
   */
  public function getGridGroupListCriteria()
  {
    $criteria = new CDbCriteria();

    if( $this->common )
    {
      $this->setCommonCondition($criteria);
    }
    else
    {
      $this->setAssignmentCondition($criteria, $this->valueList);
    }

    $baseCriteria = $this->createBaseCriteria();
    $baseCriteria->mergeWith($criteria);

    return $baseCriteria;
  }

  public function getProductGroupListCriteria($arrayValueList = [])
  {
    $criteria = new CDbCriteria();

    $this->setCommonCondition($criteria, 'AND');

    foreach($arrayValueList as $valueList)
    {
      //$this->setAssignmentCondition($criteria, $valueList, 'OR');
      $temporaryStructure = $this->structure;
      while(!empty($temporaryStructure))
      {
        $this->setAssignmentCondition($criteria, Arr::extract($valueList, $temporaryStructure), 'OR');
        array_pop($temporaryStructure);
      }
    }

    $baseCriteria = $this->createBaseCriteria();
    $baseCriteria->mergeWith($criteria);

    return $baseCriteria;
  }

  private function createBaseCriteria()
  {
    $criteria = new CDbCriteria();
    $criteria->together = true;
    $criteria->with = ['assignment'];
    $criteria->compare('t.id', '<>'.BProductParamName::ROOT_ID);
    $criteria->compare('t.parent', BProductParamName::ROOT_ID);
    $criteria->order = 'IF(t.position=0, 1, 0), t.position ASC, t.name ASC';

    return $criteria;
  }

  /**
   * @return string
   * @throws Exception
   */
  protected function renderFilter()
  {
    $template = '<div class="col-xs-2">{label}{input}</div>';

    $structureData = $this->getTree()->getChainLabels($this->valueList);

    $namePrefix = CHtml::modelName(get_class($this));
    $name = "${namePrefix}[common]";
    $input = CHtml::checkBox($name, (boolean) $this->common, ['uncheckValue' => 0]);
    $filter = [];
    $filter[] = $this->renderItem(['input' => $input], '<div class="col-xs-1 common-checkbox"><label for="'.CHtml::getIdByName($name).'">Общие &nbsp;</label><div>{input}</div></div>');

    if( $this->common )
      return implode(' ', $filter);

    foreach($this->structure as $field)
    {
      if( empty($structureData[$field]) )
        continue;

      asort($structureData[$field]);

      $items = ['' => '[Все]'] + $structureData[$field];

      $data = [
        'label' => CHtml::label(Arr::get($this->labelAttributes, $field, '&nbsp;'), "{$namePrefix}[$field]"),
        'input' => CHtml::dropDownList("{$namePrefix}[$field]", Arr::get($this->valueList, $field), $items, ['class' => 'form-control col-xs-2 input-sm'])
      ];

      $filter[] = $this->renderItem($data, $template);
    }

    return implode(' ', $filter);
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

  private function renderItem($data, $template)
  {
    return ViewHelper::replace($template, $data, true);
  }

  private function setCondition(CDbCriteria $criteria, $field, $value)
  {
    if( empty($value) )
      return;

    $criteria->addCondition("{$this->tablePrefix}.{$field} = :{$field}");
    $criteria->params[":{$field}"] = $value;
  }

  private function setCommonCondition(CDbCriteria $criteria, $operator = 'AND')
  {
    $criteria->addCondition('

     (
      assignment.param_id IS NULL 
      OR (
        assignment.partition_id = 0 
        AND assignment.section_id = 0 
        AND assignment.type_id  = 0 
        AND assignment.category_id = 0 
        AND assignment.collection_id = 0
        )
     )');
    //$criteria->addCondition('t.id = 2');
/*  $condition = [];
    foreach(AssignmentHelper::arrayTypeToField($this->structure) as $field)
    {
      $condition["{$this->tablePrefix}.{$field}"] = 0;
    }
    $criteria->addColumnCondition($condition, 'AND', $operator);*/
  }

  private function setAssignmentCondition(CDbCriteria $criteria, $valueList, $operator = 'AND')
  {
    $conditionColumn = [];
    foreach($valueList as $element => $value)
    {
      if( empty($value) )
        break;

      $field = AssignmentHelper::typeToField($element);
      $conditionColumn["{$this->tablePrefix}.{$field}"] = $value;
    }

    if( !empty($conditionColumn) )
      $criteria->addColumnCondition($conditionColumn, 'AND', $operator);
    //else
     // $criteria->addCondition(' 0 ');
  }
}
