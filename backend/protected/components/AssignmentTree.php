<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.DaoAssignment');

class AssignmentTree
{
  /**
   * @var DaoAssignment
   */
  private $dao;

  private $tree;

  private $chain;

  private $selected;

  public function __construct($chain)
  {
    $this->dao = new DaoAssignment();
    $this->chain = $chain;
  }

  public function buildTree()
  {
    $listData = $this->getStructureElementsList($this->chain);
    $treeData = $this->getTreeData();

    $this->tree = $this->createTree(AssignmentHelper::fieldToType(Arr::reset($this->chain)), $listData, $treeData);
  }

  public function setSelected($productId)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('product_id', $productId);
    $associations = $this->dao->getAssignmentsRaw($criteria);

    foreach($associations as $association)
    {
      foreach($this->chain as $field)
      {
        if( !isset($association[$field]) )
          continue;

        $value = $association[$field];
        $this->selected[$field][$value] = $value;
      }
    }
  }

  public function sort()
  {

  }

  public function getTree()
  {
    return $this->tree;
  }

  protected function createTree($firstType, &$listData, &$treeData)
  {
    $tree = [];
    foreach($listData[$firstType] as $item)
    {
      $element = $this->createElement($item, $firstType);
      $this->createChildren($element, $treeData, $listData);

      $tree[] = $element;
    }

    return $tree;
  }

  protected function createChildren(&$parent, &$treeData, &$listData)
  {
    if( !isset($treeData[$parent['type']]) )
      return;

    foreach($treeData[$parent['type']] as $treeDataItem)
    {
      if( $treeDataItem['dst_id'] != $parent['id'] )
        continue;

      $element = $this->createElement($listData[$treeDataItem['src']][$treeDataItem['src_id']], $treeDataItem['src']);
      $this->createChildren($element, $treeData, $listData);
      $parent['children'][] = $element;
    }
  }

  protected function createElement($item, $type)
  {
    $field = AssignmentHelper::typeToField($type);
    return [
      'id' => $item['id'],
      'type' => $type,
      'text' => $item['name'],
      'name' => BApplication::CLASS_PREFIX.AssignmentHelper::$classPrefix.'['.$field.']['.$item['id'].']',
      'selected' => isset($this->selected[$field], $this->selected[$field][$item['id']]),
      'children' => [],
    ];
  }

  protected function getStructureElementsList($chain)
  {
    $list = [];

    foreach($chain as $field)
    {
      $list[AssignmentHelper::fieldToType($field)] = Arr::indexBy($this->dao->getStructureElements(AssignmentHelper::fieldToTableName($field), []), 'id');
    }

    return $list;
  }

  protected function getTreeData()
  {
    return Arr::indexBy($this->dao->getAssignmentsTree([]), 'dst');
  }
}