<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.AbstractSqlIterator');
class OfferIterator extends AbstractSqlIterator
{
  protected $prices;

  protected $old_prices;

  protected $remainders;

  protected $warehouses;

  /**
   * @var TemporaryDbManager
   */
  protected $dbManager;

  public function __construct(CDbCriteria $criteria, $table = DaoOfferBehavior::OFFER_TABLE, $chunkSize = 1000)
  {
    parent::__construct($criteria, $table, $chunkSize);

    $this->init();
  }

  public function current()
  {
    $offer = parent::current();

    if( $price = Arr::get($this->prices, $offer['sync_id']) )
      $offer['price'] = $price['unit_price'];

    if( $oldPrice = Arr::get($this->old_prices, $offer['sync_id']) )
      $offer['price_old'] = $oldPrice['unit_price'];

    $dataContainer = new AggregatorContainer();

    $remainders = array();
    if( $remainder = Arr::get($this->remainders, $offer['sync_id']) )
      $remainders[$offer['sync_id']] = $remainder;

    $dataContainer->setRemainders($remainders);
    //$dataContainer->setWarehouses($this->warehouses);

    $out = array();
    Arr::insertIfExistsList($offer, $out, array('id', 'sync_id', 'price', 'price_old'));
    $dataContainer->setRawData($out);

    return $dataContainer;
  }

  public function afterFetchData()
  {
    $offerIdList = array_keys(Arr::indexBy($this->getDataProvider()->getData(), 'sync_id'));

    $this->prices = Arr::indexBy($this->dbManager->findProductPrices($offerIdList, 'Розница', 'offer_id'), 'offer_id', Arr::MERGE_INDEX_TYPE);
    $this->old_prices = Arr::indexBy($this->dbManager->findProductPrices($offerIdList, 'Старая розничная цена', 'offer_id'), 'offer_id', Arr::MERGE_INDEX_TYPE);
    $this->remainders = Arr::indexBy($this->dbManager->findRemainders($offerIdList), 'offer_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
  }

  public function clearCache()
  {
    $this->prices = array();
    $this->old_prices = array();
    $this->remainders = array();
  }

  protected function init()
  {
    parent::init();

    $this->dbManager = new TemporaryDbManager();
    $this->warehouses = Arr::indexBy($this->dbManager->findWarehouses(), 'id');
  }
}