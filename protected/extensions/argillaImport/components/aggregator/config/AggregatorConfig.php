<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.aggregator.config.AbstractAggregatorConfig');

class AggregatorConfig extends AbstractAggregatorConfig
{
  public $groupBy;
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
    return new ParameterAggregate($this);
  }

  public function addProductAttribute(InterfaceConfigAttribute $configAttribute)
  {
    $this->productAttributes[$configAttribute->getAttribute()] = $configAttribute;
  }

  public function addAssignmentAttribute(InterfaceConfigAttribute $configAttribute)
  {
    $this->assignmentAttributes[$configAttribute->getAttribute()] = $configAttribute;
  }

  public function addParameterAttribute($index, ParamContainer $paramContainer)
  {
    $this->parameterAttributes[$index] = $paramContainer;
  }
}