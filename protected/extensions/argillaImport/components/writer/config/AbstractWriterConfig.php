<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractWriterConfig
{
  protected $uniqueAttribute;

  protected $assignmentStructure;

  protected $parametersGroupByAssignment;

  public function getAssignmentStructure()
  {
    return $this->assignmentStructure;
  }

  public function getParametersGroupByAssignment()
  {
    return $this->parametersGroupByAssignment;
  }

  public function setUniqueAttribute($uniqueAttribute)
  {
    $this->uniqueAttribute = $uniqueAttribute;
  }

  public function getUniqueAttribute()
  {
    return $this->uniqueAttribute;
  }
}