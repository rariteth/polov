<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class AssignmentWriter extends AbstractLogClass
{
  /**
   * @var DaoAssignment
   */
  protected $dao;

  /**
   * @var AssignmentTreeWriter
   */
  protected $assignmentTreeWriter;

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);
    $this->init();
  }

  public function setAssignmentStructure(array $structure)
  {
    $this->assignmentTreeWriter->setAssignmentStructure($structure);
  }

  public function addAssignments($productId, array $assignmentsData)
  {
    foreach($assignmentsData as $item)
    {
      $this->createAssignmentData($item);
      $this->createAssignmentRelations($productId, $item);
    }
  }

  public function updateAssignments($productId, array $assignmentsData)
  {
    $this->dao->deleteAssignmentsByAttributes(['product_id' => $productId]);
    $this->addAssignments($productId, $assignmentsData);
  }

  /**
   * @param AssignmentContainer[] $assignmentsData
   */
  protected function createAssignmentData(&$assignmentsData)
  {
    foreach($assignmentsData as &$element)
    {
      $parentElement = $this->getParent($element, $assignmentsData);

      if( $structureElement = $this->getStructureElement($element, $parentElement) )
      {
        $element->setId($structureElement['id']);
      }
      else
      {
        $element->setId($this->saveStructureElement($element));
        $this->assignmentTreeWriter->createAssignmentTree($element, $parentElement);
      }
    }
  }

  protected function getParent(AssignmentContainer $element, $assignmentsData)
  {
    if( !$parentType = Arr::get($this->assignmentTreeWriter->getAssignmentStructure(), $element->getStructureElement()) )
      return null;

    return Arr::get($assignmentsData, $parentType);
  }

  /**
   * @param $productId
   * @param AssignmentContainer[] $assignmentsData
   */
  protected function createAssignmentRelations($productId, $assignmentsData)
  {
    $data = array(
      'product_id' => $productId,
      'visible' => 1
    );
    foreach($assignmentsData as $container)
    {
      $data[$container->getStructureElement()] = $container->getId();
    }

    $this->dao->saveAssignment($data);
  }

  protected function init()
  {
    $this->dao = new DaoAssignment();
    $this->assignmentTreeWriter = new AssignmentTreeWriter();
  }

  private function getStructureElement(AssignmentContainer $element, AssignmentContainer $parent = null)
  {
    $attributes = array();

    if( !empty($element->getSyncId()) )
      $attributes['sync_id'] = $element->getSyncId();
    else
    {
      $attributes['name'] = $element->getName();

      if( isset($parent) && !empty($parent->getId()) )
      {
        if( $idList = $this->assignmentTreeWriter->getAllowedIdList($element, $parent) )
          $attributes['id'] = $idList;
      }
    }

    $table = AssignmentHelper::fieldToTableName($element->getStructureElement());

    return $this->dao->getStructureElement($table, $attributes, true);
  }

  private function saveStructureElement(AssignmentContainer $element)
  {
    $table = AssignmentHelper::fieldToTableName($element->getStructureElement());
    $attributes = array(
      'name' => $element->getName(),
      'url' => ImportHelper::createUniqueUrl($table, Utils::translite($element->getName())),
      'visible' => $element->getVisible()
    );

    if( $element->getSyncId() )
      $attributes['sync_id'] = $element->getSyncId();

    return $this->dao->insertStructureElement($table, $attributes);
  }
}