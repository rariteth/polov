<?php
/***/
class StructureList extends StructureTree implements JsonSerializable
{
  
  private $list;
  
  public function __construct($chain)
  {
    parent::__construct($chain);
  }
  
    
  /**
   * @return AssignmentTreeElement[]
   */
  public function getList()
  {
    if( is_null($this->list) )
    {
      $this->list=$this->getStructureElementsList($this->chain);
    }
    
    return $this->list;
  }
    
    
  
}