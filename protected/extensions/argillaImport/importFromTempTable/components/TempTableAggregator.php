<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class TempTableAggregator extends AbstractAggregator
{
  /**
   * @var TempTableAggregatorConfig
   */
  protected $config;

  /**
   * @var ProductAggregate
   */
  protected $productAggregate;

  /**
   * @var ParameterAggregate
   */
  protected $parameterAggregate;

  /**
   * @var AssignmentAggregate
   */
  protected $assignmentAggregate;

  /**
   * @var TempTableOfferAggregate
   */
  protected $offerAggregate;

  /**
   * @var RemaindersAggregate
   */
  protected $remaindersAggregate;

  /**
   * @var ParameterConverter
   */
  protected $parameterConverter;

  public function init()
  {
    parent::init();

    $this->productAggregate = $this->config->createProductAggregate();
    $this->parameterAggregate = $this->config->createParameterAggregate();
    $this->assignmentAggregate = $this->config->createAssignmentAggregate();
    $this->offerAggregate = $this->config->crateOfferAggregate();
    $this->offerAggregate->setParameterAggregate($this->parameterAggregate, $this->config->cutOfferPropertiesConfig());

    $this->remaindersAggregate = $this->config->createRemaindersAggregate();
  }

  /**
   * @param AggregatorContainer $container
   *
   * @return array
   */
  protected function processData(AggregatorContainer $container)
  {
    $parameters = $container->getParameters();
    $properties = $this->parameterAggregate->cutParameters($this->config->cutProductPropertiesConfig(), $parameters);
    foreach($properties as $attribute => $value)
    {
      $container->setProductAttribute($attribute, $value);
    }

    $assignments = $this->parameterAggregate->cutParameters($this->config->cutProductAssignmentsConfig(), $parameters);
    $assignments['brand'] = $container->getProductAttribute('brand');
    $mergedAssignments = array();
    foreach($container->getAssignments() as $assignment)
    {
      $mergedAssignments[] = CMap::mergeArray($assignment, $assignments);
    }

    $data = array(
      'product' => $this->productAggregate->prepareData($container->getProduct()),
      'assignments' => $this->assignmentAggregate->prepareData($mergedAssignments),
      'parameters' => $this->parameterAggregate->prepareData($parameters),
      'offers' => $this->offerAggregate->prepareData($container->getOffers()),
      'remainders' => $this->remaindersAggregate->prepareData($container->getRemainders()),
      'warehouses' => $this->remaindersAggregate->prepareWarehouses($container->getWarehouses())
    );

    return $data;
  }
}