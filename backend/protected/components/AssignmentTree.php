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
  
  private $defaultSelect;
  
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
    if( empty($productId) )
      return;
    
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
      
      if( !empty($association['default_select']) )
        foreach(array_reverse($this->chain) as $field)
          if( !empty($association[$field]) )
          {
            $this->defaultSelect[$field][$association[$field]] = $association[$field];
            break;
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
  
  /**
   * @param $treeIndex
   *
   * @return AssignmentTreeElement|null
   */
  public function getByIndex($treeIndex)
  {
    $delimiter = '_';
    $chunks = explode($delimiter, $treeIndex);
    
    $arrowIndex = array_shift($chunks);
    if( !isset($this->tree[$arrowIndex]) )
      return null;
    $element = $this->tree[$arrowIndex];
    
    foreach($chunks as $chunk)
    {
      $arrowIndex .= $delimiter.$chunk;
      
      if( isset($element['children'][$arrowIndex]) )
        $element = $element['children'][$arrowIndex];
    }
    
    return $element;
  }
  
  protected function createTree($firstType, &$listData, &$treeData)
  {
    $tree = [];
    foreach($listData[$firstType] as $item)
    {
      $element = $this->createElement($item, $firstType, null);
      $this->createChildren($element, $treeData, $listData);
      $tree[$element->getIndex()] = $element;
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
      
      $element = $this->createElement($listData[$treeDataItem['src']][$treeDataItem['src_id']], $treeDataItem['src'], $parent);
      $this->createChildren($element, $treeData, $listData);
      $parent['children'][$element->getIndex()] = $element;
    }
  }
  
  protected function createElement($item, $type, $parent)
  {
    $field = AssignmentHelper::typeToField($type);
    $element = new AssignmentTreeElement();
    $element['id'] = $item['id'];
    $element['type'] = $type;
    $element['parent'] = $parent;
    $element['text'] = $item['name'];
    $element['name'] = BApplication::CLASS_PREFIX.AssignmentHelper::$classPrefix.'['.$field.']['.$item['id'].']';
    $element['name'] = BApplication::CLASS_PREFIX.AssignmentHelper::$classPrefix.'['.$field.']['.$item['id'].']';
    $element['nameDefault'] = BApplication::CLASS_PREFIX.AssignmentHelper::$classPrefix.'[defaultAssignmentSelect]';
    //$element['name'] = BApplication::CLASS_PREFIX.AssignmentHelper::$classPrefix.'[assignmentTree]'.'['.str_replace('_', '][',$element->getIndex()).']';
    $element['selected'] = isset($this->selected[$field], $this->selected[$field][$item['id']]);
    $element['selectedDefault'] = isset($this->defaultSelect[$field], $this->defaultSelect[$field][$item['id']]);
    $element['children'] = [];
    
    return $element;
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