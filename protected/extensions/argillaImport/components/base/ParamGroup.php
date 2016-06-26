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

  protected $assignments;

  protected $name;

  public function groupByAssignment($assignment)
  {
    $this->assignments[$assignment] = $assignment;
  }

  /**
   * @param AssignmentContent $assignmentContainerList
   *
   * @return string
   */
  public function setAssignment($assignmentContainerList)
  {
    if( empty($this->assignments) )
      return $this->commonGroupName;

    $groupName = array();
    foreach($this->assignments as $assignment)
    {
      $groupName[$assignment] = $assignmentContainerList[$assignment]->getName();
    }

    $this->name = implode(' - ', $groupName);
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
}