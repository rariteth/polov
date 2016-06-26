<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CsvAggregatorConfig extends AggregatorConfig
{
  public $groupBy = 0;

  public function createAssignmentAggregate()
  {
    return new CsvAssignmentAggregate($this);
  }

  public function createParameterAggregate()
  {
    return new CsvParameterAggregate($this);
  }

  //private $productAttributesCache;

//  private $assignmentAttributesCache;

/*  public function getProductAttributes()
  {
    if( !isset($this->productAttributesCache) )
    {
      $this->productAttributesCache = ImportHelper::convertColumnIndexes($this->productAttributes);
    }

    return $this->productAttributesCache;
  }

  public function getAssignmentAttributes()
  {
    if( !isset($this->assignmentAttributesCache) )
    {
      $this->assignmentAttributesCache = ImportHelper::convertColumnIndexes($this->assignmentAttributes);
    }

    return $this->assignmentAttributesCache;
  }*/
}