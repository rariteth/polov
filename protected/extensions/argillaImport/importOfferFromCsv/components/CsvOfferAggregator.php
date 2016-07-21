<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CsvOfferAggregator extends AbstractAggregator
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
   * @var GroupCollector
   */
  protected $groupCollector;

  public function init()
  {
    parent::init();

    $this->productAggregator = $this->config->createProductAggregate();
    $this->parameterAggregator = $this->config->createParameterAggregate();

    $this->groupCollector = new GroupCollector($this->config->getGroupBy());
    $this->groupCollector->setOnFinishCollectionHandler(array($this, 'process'));
  }

  public function collectData(AggregatorContainer $container)
  {
    $data = $container->getRawData();

    $idList = explode('#', $data[$this->config->getGroupBy()]);
    $data['productSyncId'] = Arr::get($idList, 0);
    $data['offerSyncId'] = Arr::get($idList, 1);

    $this->groupCollector->check($data);
  }

  public function process($data)
  {
    if( count($data) > 1 )
    {
      $data = array(Arr::mergeByColumn($data));
    }

    $offers = array();
    foreach($data as $offer)
    {
      $offerData = $this->productAggregator->prepareData($offer);
      Arr::insertIfExistsList($offer, $offerData, array(
        'productSyncId' => 'product_sync_id',
        'offerSyncId' => 'sync_id',
      ));

      $offerData['parameters'] = $this->parameterAggregator->prepareData($offer);
      $offers[] = $offerData;
    }

    $processedData = array(
      'product' => array('sync_id' => reset($data)['productSyncId']),
      'offers' => $offers
    );

    $this->buffer->add($processedData);
  }
}