<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\product\repository;
use argilla\import\component\IRepository;
use Iterator;
use DaoAssignment;

class StructureTreeRepository implements IRepository
{
  private $dao;

  public function __construct()
  {
    $this->dao = new DaoAssignment();
  }

  public function insertPart(Iterator$treeList)
  {
    foreach($treeList as $tree)
    {
      $this->insert($tree);
    }
  }

  public function updatePart(Iterator $iterator)
  {
    // TODO: Implement updatePart() method.
  }

  public function getTreeData()
  {
    return $this->dao->getAssignmentsTree([]);
  }

  private function insert($tree)
  {
    $data = array(
      'src' =>  $this->getFieldByClass($tree['source']),
      'src_id' => $tree['source']->id,
      'dst' => $this->getFieldByClass($tree['destination']),
      'dst_id' => $tree['destination']->id
    );

    $this->dao->saveAssignmentTree($data);
  }

  private function getFieldByClass($class)
  {
    $class = explode('\\', get_class($class));
    return strtolower(end($class));
  }
}