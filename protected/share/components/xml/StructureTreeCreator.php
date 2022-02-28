<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.xml.StructureIndexCreator');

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
   * @var DaoAssignment
   */
  protected $daoAssignment;
  
  public function __construct(CDbCriteria $criteria)
  {
    $this->criteria = $criteria;
    $this->daoAssignment = new DaoAssignment();
    $this->structureIndexCreator = new StructureIndexCreator();
  }
  
  protected function getAssignments()
  {
    $criteria = new CDbCriteria();
    $criteria->addCondition('product.parent IS NULL OR product.parent=0');
    $criteria->compare('a.default_select', 1);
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
          $parentId = end($idElements);
          $id = $this->structureIndexCreator->create($structureElement, $assignment[$idIndex], $parentId);
          $idElements[] = $id;
          
          if( !isset($categories[$id]) )
          {
            $categories[$id] = array(
              'id' => $id,
              'name' => XmlHelper::escape($assignment[$nameIndex])
            );
            
            if( !empty($parentId) )
              $categories[$id]['parent'] = $parentId;
          }
        }
      }
    }
    
    return $categories;
  }
}