<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */

class SimpleAggregator extends AbstractAggregator
{
  /**
   * @var GroupCollector
   */
  protected $groupCollector;

  /**
   * @var SimpleAggregatorConfig
   */
  protected $config;

  /**
   * @var ImportDataProcessor
   */
  protected $importDataProcessor;

  public function init()
  {
    $attributes = $this->config->getAttributes(SimpleAggregatorConfig::WRITER_CONFIG_SECTION)->getConfigAttributes();
    /**
     * @var SimpleWriterConfig $writerConfig
     */
    $writerConfig = $this->writer->getConfig();
    $writerConfig->setTable($attributes['table']->getProperties()['value']);
    $this->config->setGroutIndex($attributes['groupIndex']->getProperties()['value']);
    $writerConfig->setUniqueAttribute($attributes['uniqueAttribute']->getProperties()['value']);

    parent::init();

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

    foreach($this->config->getAttributes(SimpleAggregatorConfig::FILE_CONFIG_SECTION)->getConfigAttributes() as $configAttribute)
    {
      $productAttributes[$configAttribute->getAttribute()] = $this->importDataProcessor->process($configAttribute, $data);
    }

    return $productAttributes;
  }

  public function finish()
  {
    $this->groupCollector->finishCollection();

    parent::finish();
  }
}