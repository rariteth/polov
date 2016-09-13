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

  /**
   * @var RemaindersAggregate
   */
  protected $remaindersAggregate;

  public function init()
  {
    parent::init();

    $this->productAggregator = $this->config->createProductAggregate();
    $this->parameterAggregator = $this->config->createParameterAggregate();
    $this->assignmentAggregator = $this->config->createAssignmentAggregate();
    $this->offerAggregate = $this->config->crateOfferAggregate();
    $this->remaindersAggregate = $this->config->createRemaindersAggregate();
  }

  /**
   * @param AggregatorContainer $container
   *
   * @return array
   */
  protected function processData(AggregatorContainer $container)
  {
    $paramToProperty = array(
      'af4a39c0-ad29-11e4-80fc-448a5b5dd583' => 'name_site', // Наименование_сайт
      '655cef65-3819-11e4-80dc-6805ca04632d' => 'name_1c', // Номенклатура_сайта
      'c14a5248-bd9b-11e4-80fc-448a5b5dd583' => 'name_market', // Модель_Маркет
      '6a5a9b9d-5502-11e4-80f8-448a5b5dd583' => 'model',
      'f23a2cb9-5502-11e4-80f8-448a5b5dd583' => 'novelty', //Новинка
      'fd07f0de-5502-11e4-80f8-448a5b5dd583' => 'hit', //Хит_продаж
      '18d6fadc-5503-11e4-80f8-448a5b5dd583' => 'sale', //Распродажа
      '218d9e8f-5503-11e4-80f8-448a5b5dd583' => 'action',  //Акция
      '341bd238-5503-11e4-80f8-448a5b5dd583' => 'gift'  //Подарок
    );

    $paramToAssignments = array(
      'ac60909c-585e-11e4-80f9-448a5b5dd583' => 'year',
    );

    $commonParameters = array();
    $groupByAssignment = 'partition_id';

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
        $parameter->getParamGroup()->groupByAssignment($groupByAssignment);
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
      'assignments' => $this->assignmentAggregator->prepareData($assignments),
      'parameters' => $this->parameterAggregator->prepareData($parameters),
      'offers' => $this->offerAggregate->prepareData($container->getOffers()),
      'remainders' => $this->remaindersAggregate->prepareData($container->getRemainders()),
      'warehouses' => $this->remaindersAggregate->prepareWarehouses($container->getWarehouses())
    );

    return $data;
  }
}