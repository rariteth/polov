<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class AssignmentContainer
{
  protected $structureElement;

  protected $name;

  /**
   * Зарезервировано на будующее
   */
  protected $id;

  protected $syncId;

  public function __construct($structureElement)
  {
    $this->structureElement = $structureElement;
  }

  public function getStructureElement()
  {
    return $this->structureElement;
  }

  public function setName($name)
  {
    $this->name = $name;
  }

  public function getName()
  {
    return $this->name;
  }

  public function setSyncId($syncId)
  {
    $this->syncId = $syncId;
  }

  public function getSyncId()
  {
    return $this->syncId;
  }

  public function setId($id)
  {
    $this->id = $id;
  }

  public function getId()
  {
    return $this->id;
  }

  public function getVisible()
  {
    return true;
  }
}