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

  protected $assignmentStructure = array();

  protected $allowedUpdateAttributes;

  /**
   * @param array $assignmentStructure
   *
   * 'Родитель' => 'Потомок'
   * Пример:
   * array(
   *  'section_id' => 'partition_id',
   *  'type_id' => 'section_id',
   * );
   */
  public function setAssignmentStructure(array $assignmentStructure)
  {
    $this->assignmentStructure = $assignmentStructure;
  }

  public function getAssignmentStructure()
  {
    return $this->assignmentStructure;
  }

  public function setUniqueAttribute($uniqueAttribute)
  {
    $this->uniqueAttribute = $uniqueAttribute;
  }

  public function getUniqueAttribute()
  {
    return $this->uniqueAttribute;
  }

  public function getAllowedUpdateAttributes()
  {
    return $this->allowedUpdateAttributes;
  }

  public function addAllowedUpdateAttribute($attribute)
  {
    $this->allowedUpdateAttributes[$attribute] = $attribute;
  }
}