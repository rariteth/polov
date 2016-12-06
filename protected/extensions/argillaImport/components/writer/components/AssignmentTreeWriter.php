<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class AssignmentTreeWriter
{
  /**
   * @var DaoAssignment
   */
  private $dao;

  private $structure;

  private $tree;

  public function __construct()
  {
    $this->dao = new DaoAssignment();
    $this->loadData();
  }

  public function setAssignmentStructure(array $structure)
  {
    $this->structure = $structure;
  }

  public function getAssignmentStructure()
  {
    return $this->structure;
  }

  public function getAllowedIdList(AssignmentContainer $element, AssignmentContainer $parentElement = null)
  {
    $item = array(
      'src' =>  AssignmentHelper::fieldToType($element->getStructureElement()),
      'src_id' => $element->getId(),
      'dst' => AssignmentHelper::fieldToType($parentElement->getStructureElement()),
      'dst_id' => $parentElement->getId()
    );

    $list = Arr::get($this->tree, $this->createIndex($item), []);
    return array_keys($list);
  }

  public function createAssignmentTree(AssignmentContainer $element, AssignmentContainer $parentElement = null)
  {
    if( empty($element) || empty($parentElement) )
      return;

    $item = array(
      'src' =>  AssignmentHelper::fieldToType($element->getStructureElement()),
      'src_id' => $element->getId(),
      'dst' => AssignmentHelper::fieldToType($parentElement->getStructureElement()),
      'dst_id' => $parentElement->getId()
    );

    $this->dao->saveAssignmentTree($item);
    $this->tree[$this->createIndex($item)][$item['src_id']] = $item;
  }

  protected function loadData()
  {
    $this->tree = [];

    foreach($this->dao->getAssignmentsTree([]) as $item)
    {
      $this->tree[$this->createIndex($item)][$item['src_id']] = $item;
    }
  }

  protected function createIndex($item)
  {
    return implode('_', [$item['src'], $item['dst'], $item['dst_id']]);
  }
}