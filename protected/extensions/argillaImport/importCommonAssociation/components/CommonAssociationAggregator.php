<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CommonAssociationAggregator extends AbstractAggregator
{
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

    if( empty($preparedData['dst_id']) )
      return;
    else if(is_array($preparedData['dst_id']))
    {
      $template = $preparedData;
      foreach($preparedData['dst_id'] as $dstId)
      {
        $template['dst_id'] = $dstId;
        $this->buffer->add($template);
      }
    }
    else
      $this->buffer->add($preparedData);
  }

  public function prepareData(array $data)
  {
    $productAttributes = array();

    foreach($this->config->getAttributes(CommonAssociationAggregatorConfig::ASSOCIATION_CONF_SECTION)->getConfigAttributes() as $configAttribute)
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