<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.product.ProductSqlIterator');
Yii::import('frontend.extensions.eurowine.EurowineApi');

class ProductIterator extends ProductSqlIterator
{
  protected $remainders;

  protected $prices;

  protected $warehouses;

  /**
   * @var EurowineApi
   */
  protected $source;

  private $uidList;

  public function current()
  {
    $product = parent::current();

    $dataContainer = new AggregatorContainer();
    $dataContainer->setProductAttribute('id', $product['id']);
    $dataContainer->setProductAttribute('sync_id', $product['sync_id']);
    $dataContainer->setProductAttribute('price', $product['price']);
    $dataContainer->setProductAttribute('price_old', $product['price_old']);

    if( $priceData = Arr::get($this->prices, $product['sync_id']) )
    {
      if( !empty(floatval($priceData['price'])) )
        $dataContainer->setProductAttribute('price', $priceData['price']);
      $dataContainer->setProductAttribute('price_old', $priceData['price_old']);
    }

    $dataContainer->setRawData([
      'id' => $product['id'],
      'sync_id' => $product['sync_id'],
      'price' => $product['price'],
      'price_old' => $product['price_old'],
      'dump' => $product['dump'],
      'amount_main' => $product['amount_main'],
      'amount_other' => $product['amount_other']
    ]);

    if( $remainder = Arr::get($this->remainders, $product['sync_id']) )
    {
      $dataContainer->setRemainders($remainder);
    }
    //$dataContainer->setWarehouses($this->warehouses);

    return $dataContainer;
  }

  public function afterFetchData()
  {
    $this->uidList = CHtml::listData($this->dataProvider->getData(), 'id', 'sync_id');
    $this->prices = Arr::indexBy($this->source->getPrices($this->uidList), 'id_assortment');
    $this->remainders = CHtml::listData($this->source->getRemainders($this->uidList), 's_storage', 'res_count', 'id_assortment');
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
  }
}