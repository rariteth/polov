<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class StructureTreeCreator
{
  /**
   * @var StructureIndexCreator $structureIndexCreator
   */
  protected $structureIndexCreator;

  /**
   * @var CDbCriteria
   */
  protected $criteria;

  /**
   * @var DaoParametersBehavior
   */
  protected $daoAssignment;

  public function __construct(CDbCriteria $criteria)
  {
    $this->criteria = $criteria;
    $this->daoAssignment = new DaoAssignmentBehavior();
    $this->daoAssignment->init();

    $this->structureIndexCreator = new StructureIndexCreator();
  }

  protected function getAssignments()
  {
    $criteria = new CDbCriteria();
    $criteria->addCondition('product.parent IS NULL OR product.parent=0');
    $criteria->mergeWith($this->criteria);

    return $this->daoAssignment->getVisibleAssignments($criteria);
  }

  public function createTree($catalogStructure)
  {
    $baseStructureElement = Arr::get($catalogStructure, 0);

    $categories = array();
    foreach($this->getAssignments() as $assignment)
    {
      if( empty($assignment[$baseStructureElement.'_id']) )
        continue;

      $idElements = array();
      foreach($catalogStructure as $structureElement)
      {
        $idIndex = $structureElement.'_id';
        $nameIndex = $structureElement.'_name';

        if( !empty($assignment[$idIndex]) )
        {
          $id = $this->structureIndexCreator->create($structureElement, $assignment[$idIndex]);
          $idElements[] = $id;

          if( !isset($categories[$id]) )
          {
            $categories[$id] = array(
              'id' => $id,
              'name' => XmlHelper::escape($assignment[$nameIndex])
            );

            $parentIdElements = $idElements;
            array_pop($parentIdElements);
            if( !empty($parentIdElements) )
            {
              $categories[$id]['parent'] = array_pop($parentIdElements);
            }
          }
        }
      }
    }

    return $categories;
  }
}