<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
use \argilla\ext\retailCrm\components\api\elements\RertailCrmStoreOffer;
use \argilla\ext\retailCrm\components\api\elements\RertailCrmStoreRemainder;

Yii::import('frontend.models.product.ProductDump');

class PriceAndRemainderAggregator extends AbstractAggregator
{
  /**
   * @var TempTableAggregatorConfig
   */
  protected $config;

  /**
   * @var RemaindersAggregate
   */
  protected $remaindersAggregate;

  public function init()
  {
    parent::init();

    $this->remaindersAggregate = $this->config->createRemaindersAggregate();
  }

  /**
   * @param AggregatorContainer $container
   *
   * @return array
   */
  protected function processData(AggregatorContainer $container)
  {
    $this->setTotalAmount($container);

    $data = array(
      'product' => $container->getProduct(),
      'productOld' => $container->getRawData(),
      'changed' => $this->isChanged($container),
      'retailCrmOffer' => $this->createRetailCrmOffer($container)
      //'remainders' => $this->remaindersAggregate->prepareData($container->getRemainders()),
      //'warehouses' => $this->remaindersAggregate->prepareWarehouses($container->getWarehouses())
    );

    return $data;
  }

  protected function isChanged(AggregatorContainer $container)
  {
    $price = Arr::get($container->getProduct(), 'price');
    if( !is_null($price) )
    {
      if( floatval($price) !== floatval($container->getRawData()['price']) )
        return true;
    }

    $priceOld = Arr::get($container->getProduct(), 'price_old');
    if( !is_null($priceOld) )
    {
      if( floatval($priceOld) !== floatval($container->getRawData()['price_old']) )
        return true;
    }

    $dump = Arr::get($container->getProduct(), 'dump');
    if( !is_null($dump)  )
    {
      if( intval($dump) !== intval($container->getRawData()['dump']) )
        return true;
    }

    $amountMain = Arr::get($container->getProduct(), 'amount_main');
    if( !is_null($amountMain)  )
    {
      if( intval($amountMain) !== intval($container->getRawData()['amount_main']) )
        return true;
    }

    $amountOther = Arr::get($container->getProduct(), 'amount_other');
    if( !is_null($amountOther)  )
    {
      if( intval($amountOther) !== intval($container->getRawData()['amount_other']) )
        return true;
    }

    return false;
  }

  protected function setTotalAmount(AggregatorContainer $container)
  {
    $amount = [
      'main' => null,
      'other' => null,
    ];

    foreach($container->getRemainders() as $warehouse => $count)
    {
      if($warehouse == WineHelper::MAIN_WAREHOUSE_ID)
        $amount['main'] += $count;
      else
        $amount['other'] += $count;
    }

    $container->setProductAttribute('amount_main', (int)$amount['main']);
    $container->setProductAttribute('amount_other', (int)$amount['other']);

    if(array_sum($amount) > 0)
      $container->setProductAttribute('dump', ProductDump::AVAILABLE);
    elseif($amount['other'] !== null)
      $container->setProductAttribute('dump', ProductDump::AVAILABLE_ORDER);
    else
      $container->setProductAttribute('dump', ProductDump::NOT_AVAILABLE);

    if( is_null($amount['other']) )
      $container->setProductAttribute('available_for_order', 0);
    else
      $container->setProductAttribute('available_for_order', 1);
  }

  protected function createRetailCrmOffer(AggregatorContainer $container)
  {
    if( !($remainders = $container->getRemainders()) )
      return null;

    $offer = new RertailCrmStoreOffer();
    $offer->setXmlId($container->getRawData()['sync_id']);

    foreach($remainders as $warehouseId => $amount)
    {
      $available = $amount;

      if( intval($warehouseId) !== WineHelper::MAIN_WAREHOUSE_ID )
        $available = $amount > 0 ? $amount : 1;

      $store = new RertailCrmStoreRemainder();
      $store->setAvailable($available);
      $store->setCode($warehouseId);
      $offer->addStore($store);
    }

    return $offer;
  }
}