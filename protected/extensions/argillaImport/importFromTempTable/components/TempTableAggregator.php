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
  protected $productAggregator;

  /**
   * @var ParameterAggregate
   */
  protected $parameterAggregator;

  /**
   * @var AssignmentAggregate
   */
  protected $assignmentAggregator;

  /**
   * @var OfferAggregate
   */
  protected $offerAggregate;

  public function init()
  {
    parent::init();

    $this->productAggregator = $this->config->createProductAggregate();
    $this->parameterAggregator = $this->config->createParameterAggregate();
    $this->assignmentAggregator = $this->config->createAssignmentAggregate();

    $this->offerAggregate = new OfferAggregate($this->config);
    $this->parameterAggregator = $this->config->createParameterAggregate();
    $this->assignmentAggregator = $this->config->createAssignmentAggregate();
  }

  /**
   * @param AggregatorContainer $container
   *
   * @return array
   */
  protected function processData(AggregatorContainer $container)
  {
    $paramToProperty = array(
      'af4a39c0-ad29-11e4-80fc-448a5b5dd583' => 'name', // Наименование_сайт
      '655cef65-3819-11e4-80dc-6805ca04632d' => 'name_1c', // номенклатура
      'c14a5248-bd9b-11e4-80fc-448a5b5dd583' => 'market_name', // название маркет
    );

    $paramToAssignments = array(
      'ac60909c-585e-11e4-80f9-448a5b5dd583' => 'year',
    );

    $commonParameters = array();
    $groupNameAttribute = $this->getParamGroupName($container, 'level_0');

    $parameters = $container->getParameters();
    $mergeAssignments = array();
    foreach($parameters as $key => $parameter)
    {
      $id = $parameter->getParamNameSyncId();

      if( isset($paramToProperty[$id]) )
      {
        $container->setProductAttribute($paramToProperty[$id], $parameter->getValue());
        unset($parameters[$key]);
      }
      if( isset($paramToAssignments[$id]) )
      {
        $mergeAssignments[$paramToAssignments[$id]] = $parameter->getValue();
        unset($parameters[$key]);
      }

      if( !isset($commonParameters[$id]) )
      {
        $parameter->setParamGroupName($groupNameAttribute);
      }
    }

    $mergeAssignments['brand'] = $container->getProductAttribute('brand');

    $assignments = array();
    foreach($container->getAssignments() as $assignment)
    {
      $assignments[] = CMap::mergeArray($assignment, $mergeAssignments);
    }

    $data = array(
      'product' => $this->productAggregator->prepareData($container->getProduct()),
      'assignment' => $this->assignmentAggregator->prepareData($assignments),
      'parameter' => $this->parameterAggregator->prepareData($parameters),
      'offers' => $this->offerAggregate->prepareData($container->getOffers())
    );

    return $data;
  }

  private function getParamGroupName(AggregatorContainer $container, $attributeName)
  {
    if( !($assignment = Arr::get($container->getAssignments(), 0)) )
      return null;

    if( !($element = Arr::get($assignment, $attributeName)) )
      return null;

    return is_string($element) ? $element : Arr::get($element, 'name');
  }
}