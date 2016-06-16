<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class AggregatorConfig extends AbstractAggregatorConfig
{
  public $groupBy;

  public $productAttributes = array();

  public $assignmentAttributes = array();

  public $parameterAttributes = array();

  public $bufferSize = 1000;

  /**
   * @return InterfaceBuffer
   */
  public function createBuffer()
  {
    return new Buffer($this->bufferSize);
  }

  /**
   * @return ProductAggregate
   */
  public function createProductAggregate()
  {
    return new ProductAggregate($this);
  }

  public function createAssignmentAggregate()
  {
    return new AssignmentAggregate($this);
  }

  public function createParameterAggregate()
  {
    return new TempParameterAggregate($this);
  }

  public function getProductAttributes()
  {
    return $this->productAttributes;
  }

  public function getParameterAttributes()
  {
    return $this->parameterAttributes;
  }

  public function getAssignmentAttributes()
  {
    return $this->assignmentAttributes;
  }
}