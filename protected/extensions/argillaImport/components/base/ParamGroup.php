<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ParamGroup
{
  protected $commonGroupName = 'Общие';

  protected $id;

  protected $groupByAssignments;

  protected $name;

  protected $assignmentTreeAttributes;

  protected $syncId;

  public function groupByAssignment($assignment)
  {
    $this->groupByAssignments[$assignment] = $assignment;
  }

  public function groupByName($name)
  {
    $this->name = $name;
  }

  /**
   * @param AssignmentContainer[] $assignmentContainerList
   *
   * @return string
   */
  public function setAssignment($assignmentContainerList)
  {
    if( empty($this->groupByAssignments) )
      return;

    $groupName = array();
    $this->assignmentTreeAttributes = array();
    foreach($this->groupByAssignments as $assignment)
    {
      if( empty($assignmentContainerList[$assignment]) || !is_object($assignmentContainerList[$assignment]) )
      {
        $e1234 = 123;
      }

      if( !method_exists($assignmentContainerList[$assignment], 'getName'))
      {
        $ewq = 4;
      }

      if( !($assignmentContainerList[$assignment] instanceof AssignmentContainer) )
      {
        $qer = 1234;
      }

      $groupName[$assignment] = $assignmentContainerList[$assignment]->getName();
      $this->assignmentTreeAttributes[$assignment] = $assignmentContainerList[$assignment]->getId();
      $this->syncId = $assignmentContainerList[$assignment]->getSyncId();
    }

    $this->name = implode(' - ', $groupName);
  }

  public function initByPartition($syncId, $partitionName)
  {
    $this->syncId = $syncId;
    $this->name = $partitionName;
  }

  public function getName()
  {
    return empty($this->name) ? $this->commonGroupName : $this->name;
  }

  public function setId($groupId)
  {
    $this->id[$this->getName()] = $groupId;
  }

  public function getId()
  {
    return isset($this->id[$this->getName()]) ? $this->id[$this->getName()] : null;
  }

  public function getAssignmentTreeAttributes()
  {
    return $this->assignmentTreeAttributes;
  }

  public function getSyncId()
  {
    return $this->syncId;
  }
}