<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CsvAggregator extends AbstractAggregator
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
   * @var GroupCollector
   */
  protected $groupCollector;

  public function init()
  {
    parent::init();

    $this->productAggregator = $this->config->createProductAggregate();
    $this->parameterAggregator = $this->config->createParameterAggregate();
    $this->assignmentAggregator = $this->config->createAssignmentAggregate();
    $this->groupCollector = new GroupCollector($this->config->groupBy);

    $this->groupCollector->setOnFinishCollectionHandler(array($this, 'process'));
  }

  public function collectData(AggregatorContainer $container)
  {
    $this->groupCollector->check($container->getRawData());
  }

  public function process($data)
  {
    $mergedData = Arr::mergeByColumn($data);

    $processedData = array(
      'product' => $this->productAggregator->prepareData($mergedData),
      'assignments' => $this->assignmentAggregator->prepareData($mergedData),
      'products' => $this->productAggregator->prepareData($mergedData),
    );

    $this->buffer->add($processedData);
  }

  public function finish()
  {
    $this->groupCollector->finishCollection();

    parent::finish();
  }

  /**
   * @return CsvAggregatorConfig
   */
  public function getConfig()
  {
    return $this->config;
  }

  protected function processData(AggregatorContainer $container)
  {

  }

/*  protected function processData(AggregatorContainer $container)
  {
    $t = 4;
    $data = array(
      'product' => $this->productAggregator->prepareData($container->getProduct()),
      'assignment' => $this->assignmentAggregator->prepareData($container->getAssignments()),
      'parameter' => $this->parameterAggregator->prepareData($container->getParameters()),
    );

    return $data;
  }*/
}