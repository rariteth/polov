<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class Aggregator extends AbstractAggregator
{
  /**
   * @var TempTableAggregatorConfig
   */
  protected $config;

  /**
   * @var ProductAggregate
   */
  protected $productAggregator;

  /**
   * @var ParameterAggregate
   */
  protected $parameterAggregator;

  /**
   * @var AssignmentAggregate
   */
  protected $assignmentAggregator;

  public function init()
  {
    parent::init();

    $this->productAggregator = $this->config->createProductAggregate();
    $this->parameterAggregator = $this->config->createParameterAggregate();
    $this->assignmentAggregator = $this->config->createAssignmentAggregate();
  }

  protected function processData(AggregatorContainer $container)
  {

    $data = array(
      'product' => $this->productAggregator->prepareData($container->getProduct()),
      'assignment' => $this->assignmentAggregator->prepareData($container->getAssignments()),
      'parameter' => $this->parameterAggregator->prepareData($container->getParameters()),
    );

    return $data;
  }
}