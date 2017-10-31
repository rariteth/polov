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
    $this->remainders = CHtml::listData($this->source->getRemainders($this->uidList), 's_storage', 'res_count', 'id_assortment');
    $this->providers = Arr::indexBy($this->source->getProviders(), 'id_dialer');
  }

  public function clearCache()
  {
    $this->uidList = [];
    $this->remainders = [];
    $this->prices = [];
    $this->providers = [];
  }

  protected function init()
  {
    $this->source = new EurowineApi();
    $this->warehouses = $this->source->getWarehouses();
    $this->processData = new ProcessData();
  }
}