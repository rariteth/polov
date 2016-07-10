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
   * @var CsvAggregatorConfig
   */
  protected $config;

  /**
   * @var CsvProductAggregate
   */
  protected $productAggregator;

  /**
   * @var CsvParameterAggregate
   */
  protected $parameterAggregator;

  /**
   * @var CsvAssignmentAggregate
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
    $this->groupCollector = new GroupCollector($this->config->getGroupBy());

    $this->groupCollector->setOnFinishCollectionHandler(array($this, 'process'));
  }

  public function collectData(AggregatorContainer $container)
  {
    $this->groupCollector->check($container->getRawData());
  }

  public function process($data)
  {
    $processedData = array(
      'product' => $this->productAggregator->prepareData($data),
      'assignments' => $this->assignmentAggregator->prepareData($data),
      'parameters' => $this->parameterAggregator->prepareData($data),
    );
    $this->buffer->add($processedData);
  }

  public function finish()
  {
    $this->groupCollector->finishCollection();

    parent::finish();
  }
}