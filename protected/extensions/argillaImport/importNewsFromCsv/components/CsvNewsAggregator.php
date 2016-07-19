<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class CsvNewsAggregator
 */
class CsvNewsAggregator extends AbstractAggregator
{
  /**
   * @var ImageAggregate
   */
  //protected $imageAggregate;

  /**
   * @var GroupCollector
   */
  protected $groupCollector;

  /**
   * @var CsvNewsAggregatorConfig
   */
  protected $config;

  protected $importDataProcessor;

  public function init()
  {
    parent::init();

    //$this->imageAggregate = $this->config->createImageAggregate();
    $this->groupCollector = new GroupCollector($this->config->getGroupBy());
    $this->groupCollector->setOnFinishCollectionHandler(array($this, 'process'));

    $this->importDataProcessor = new ImportDataProcessor();
  }

  public function collectData(AggregatorContainer $container)
  {
    $data = $container->getRawData();
    $this->groupCollector->check($data);
  }

  public function process($data)
  {
    $mergedData = Arr::mergeByColumn($data);
    $preparedData = $this->prepareData($mergedData);
    $this->buffer->add($preparedData);
  }


  public function prepareData(array $data)
  {
    $productAttributes = array();

    foreach($this->config->getAttributes(CsvNewsAggregatorConfig::NEWS_CONF_SECTION)->getConfigAttributes() as $configAttribute)
    {
      $productAttributes[$configAttribute->getAttribute()] = $this->importDataProcessor->process($configAttribute, $data);
    }

    if( !empty($productAttributes['date']) )
      $productAttributes['date'] = date('Y-m-d', strtotime($productAttributes['date']));

    return $productAttributes;
  }


  public function finish()
  {
    $this->groupCollector->finishCollection();

    parent::finish();
  }
}