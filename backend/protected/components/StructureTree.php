<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.DaoAssignment');
Yii::import('frontend.share.helpers.SortingHelper');
Yii::import('backend.components.AssignmentTreeElement');

class StructureTree implements JsonSerializable
{
    
  /**
   * @var DaoAssignment
   */
  
  private $tree;
    
  private $dao;
  
  protected $chain;
  
  private $selected;
  
  private $defaultSelect;
  
  private $nameBuilderClosure;
  
  private $nameBuilderClosureDefaults;
  
  public function __construct($chain)
  {
    $this->dao = new DaoAssignment();
    $this->chain = $chain;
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
  
  /**
   * @return AssignmentTreeElement[]
   */
  public function getTree()
  {
    if( is_null($this->tree) )
    {
      $this->buildTree();
    }
    
    return $this->tree;
  }
    
  
  /**
   * Массив выбранных значений
   *
   * @param $selectedList
   *
   * @return array
   * @throws Exception
   */
  public function getChain($selectedList)
  {
    $data = [];
    $arrayIndex = [];
    foreach($this->chain as $key => $element)
    {
      $index = implode('_', $arrayIndex);
      $data[$element] = $this->getElementList($index);
      
      if( !($selectedValue = Arr::get($selectedList, $element)) )
        break;
      
      $arrayIndex[] = $element.$selectedValue;
    }
    
    return $data;
  }
  
  public function getChainLabels($selectedList)
  {
    return array_map(function ($list) {
      return array_map(function ($innerItem) {
        return $innerItem['text'];
      }, $list);
    }, $this->getChain($selectedList));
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
  
  public function jsonSerialize()
  {
    return $this->getTree();
  }
  
  /**
   * Улаляет недопустимые дочерние элементы из $selectedList (списка выбранных элеметнов)
   *
   * @param $selectedList
   *
   * @throws Exception
   */
  public function fixSelectedList(&$selectedList)
  {
    $chain = $this->getChain($selectedList);
    
    foreach(array_reverse($selectedList) as $key => $value)
    {
      if( !isset($chain[$key][$value]) )
      {
        unset($selectedList[$key]);
      }
    }
  }
  
  public function setNameBuilder($closure)
  {
    $this->nameBuilderClosure = $closure;
  }
  
  protected function getElementList($selectedIndex = null)
  {
    if( empty($selectedIndex) )
      $tree = $this->getTree();
    else
    {
      $node = $this->getByIndex($selectedIndex);
      $tree = $node['children'];
    }
    $data = [];
    
    foreach($tree as $item)
    {
      $data[$item['id']] = $item;
    }
    
    return $data;
  }
  
  protected function buildTree()
  {
    $listData = $this->getStructureElementsList($this->chain);
    $treeData = $this->getTreeData();
    
    $this->tree = $this->createTree(AssignmentHelper::fieldToType(Arr::reset($this->chain)), $listData, $treeData);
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
      
      if( !isset($listData[$treeDataItem['src']][$treeDataItem['src_id']]) )
        continue;
      
      $element = $this->createElement($listData[$treeDataItem['src']][$treeDataItem['src_id']], $treeDataItem['src'], $parent);
      $this->createChildren($element, $treeData, $listData);
      $parent['children'][$element->getIndex()] = $element;
    }
    
    uasort($parent['children'], SortingHelper::sortBy(['text']));
  }
  
  /**
   * @param $item
   * @param $type
   * @param $parent
   *
   * @return AssignmentTreeElement
   */
  protected function createElement($item, $type, $parent)
  {
    $field = AssignmentHelper::typeToField($type);
    // Создадим объкт что бы работали ссылки, а не копировался массив
    $element = new AssignmentTreeElement();
    $element['id'] = $item['id'];
    $element['type'] = $type;
    $element['text'] = $item['name'];
    $element['name'] = $this->buildName($item, $field);
    $element['nameDefault'] = $this->buildNameDefault($item, $field);
    $element['selected'] = isset($this->selected[$field], $this->selected[$field][$item['id']]);
    $element['selectedDefault'] = isset($this->defaultSelect[$field], $this->defaultSelect[$field][$item['id']]);
    $element['children'] = [];
    $element['parent'] = $parent;
    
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
  
  /**
   * @return array
   * @throws Exception
   */
  protected function getTreeData()
  {
    return Arr::indexBy($this->dao->getAssignmentsTree([]), 'dst', Arr::ALWAYS_ARRAY_INDEX_TYPE);
  }
  
  protected function buildName($item, $field)
  {
    if( $this->nameBuilderClosure )
      call_user_func($this->nameBuilderClosure, $item, $field);
    
    //return BApplication::CLASS_PREFIX.AssignmentHelper::$classPrefix.'[assignmentTree]'.'['.str_replace('_', '][',$element->getIndex()).']';
    return BApplication::CLASS_PREFIX.AssignmentHelper::$classPrefix.'['.$field.']['.$item['id'].']';
  }
  
  protected function buildNameDefault($item, $field)
  {
    return BApplication::CLASS_PREFIX.AssignmentHelper::$classPrefix.'[defaultAssignmentSelect]';
  }
  
}