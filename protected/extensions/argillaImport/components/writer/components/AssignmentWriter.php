<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class AssignmentWriter extends AbstractLogClass
{
  protected static $assignmentTreeCacheKey = 'assignmentTree';
  /**
   * @var array
   */
  protected $structure;

  /**
   * @var DaoAssignmentBehavior
   */
  protected $dao;

  /**
   * @var WriterCache
   */
  private $cache;

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);

    $this->init();
  }

  public function setAssignmentStructure(array $structure)
  {
    $this->structure = $structure;
  }

  public function addAssignments($productId, array $assignmentsData)
  {
    foreach($assignmentsData as $item)
    {
      $this->createAssignmentData($item);
      $this->createAssignmentRelations($productId, $item);
    }
  }

  /**
   * @param AssignmentContainer[] $assignmentsData
   */
  protected function createAssignmentData(&$assignmentsData)
  {
    $newElements = array();
    $legacyElements = array();
    foreach($assignmentsData as &$element)
    {
      if( $structureElement = $this->getStructureElement($element) )
      {
        $element->setId($structureElement['id']);
        $legacyElements[$element->getStructureElement()] = $structureElement;
      }
      else
      {
        $newElements[$element->getStructureElement()] = $this->saveStructureElement($element);
        $element->setId($newElements[$element->getStructureElement()]['id']);
      }
    }

    if( !empty($newElements) )
      $this->createAssignmentTreeRecords(CMap::mergeArray($legacyElements, $newElements));
  }

  protected function createAssignmentTreeRecords($newElements)
  {
    foreach($this->structure as $attr => $parentAttr)
    {
      $element = Arr::get($newElements, $attr);
      $parentElement = Arr::get($newElements, $parentAttr);

      if( !$element || !$parentElement )
        continue;

      $data = array(
        'src' =>  AssignmentHelper::fieldToRelation($attr),
        'src_id' => $element['id'],
        'dst' => AssignmentHelper::fieldToRelation($parentAttr),
        'dst_id' => $parentElement['id']
      );

      if( $this->cache->inCache(self::$assignmentTreeCacheKey, $data) )
        continue;

      $this->dao->saveAssignmentTree($data);
      $this->cache->add(self::$assignmentTreeCacheKey, $data);
    }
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
    $this->dao = new DaoAssignmentBehavior();
    $this->dao->init();

    $this->cache = new WriterCache();

    foreach($this->dao->getAssignmentsTree(array(), true) as $assignmentTree)
    {
      $this->cache->add(self::$assignmentTreeCacheKey, $assignmentTree);
    }
  }

  private function getStructureElement(AssignmentContainer $element)
  {
    $attributes = array();

    if( !empty($element->getSyncId()) )
      $attributes['sync_id'] = $element->getSyncId();
    else
      $attributes['name'] = $element->getName();

    $table = AssignmentHelper::tableNameToModel(AssignmentHelper::fieldToModel($element->getStructureElement()));

    return $this->dao->getStructureElement($table, $attributes, true);
  }

  private function saveStructureElement(AssignmentContainer $element)
  {
    $table = AssignmentHelper::tableNameToModel(AssignmentHelper::fieldToModel($element->getStructureElement()));
    $attributes = array(
      'name' => $element->getName(),
      'url' => ImportHelper::createUniqueUrl($table, Utils::translite($element->getName())),
      'visible' => $element->getVisible()
    );

    if( $element->getSyncId() )
      $attributes['sync_id'] = $element->getSyncId();

    $id = $this->dao->insertStructureElement($table, $attributes);

    return $this->dao->getStructureElement($table, array('id' => $id), true);
  }
}