<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.product.ProductSqlIterator');
Yii::import('frontend.extensions.eurowine.EurowineApi');
Yii::import('frontend.extensions.importPriceAndRemainder.ProcessData');

class PriceAndRemainderIterator extends ProductSqlIterator
{
  public $providers;

  protected $remainders;

  protected $prices;

  protected $warehouses;

  /**
   * @var EurowineApi
   */
  protected $source;

  /**
   * @var ProcessData
   */
  protected $processData;

  private $uidList;

  public function current()
  {
    return $this->processData->run(parent::current(), $this->prices, $this->remainders, $this->providers);
  }

  public function afterFetchData()
  {
    $this->uidList = CHtml::listData($this->dataProvider->getData(), 'id', 'sync_id');
    $this->prices = Arr::indexBy($this->source->getPrices($this->uidList), 'id_assortment');
    $remaindersBySyncId = CHtml::listData($this->source->getRemainders($this->uidList), 's_storage', 'res_count', 'id_assortment');
    $this->remainders = $this->confrontByProductId($remaindersBySyncId);
  }

  public function clearCache()
  {
    $this->uidList = [];
    $this->remainders = [];
    $this->prices = [];
  }

  protected function init()
  {
    $this->source = new EurowineApi();
    $this->warehouses = $this->source->getWarehouses();
    $this->processData = new ProcessData();
    $this->providers = Arr::indexBy($this->source->getProviders(), 'id');
  }

  protected function confrontByProductId($remainders)
  {
    if( empty($remainders) )
      return $remainders;

    $confrontedIdList = [];
    foreach($this->getDataProvider()->getData() as $product)
    {
      if( !($syncId = Arr::get($product, 'sync_id')) )
        continue;

      $confrontedIdList[$syncId] = $product['id'];
    }

    $confrontedData = [];
    foreach($remainders as $syncId => $data)
    {
      if( !($productId = Arr::get($confrontedIdList, $syncId)) )
        continue;

      $confrontedData[$productId] = $data;
    }

    return $confrontedData;
  }
}