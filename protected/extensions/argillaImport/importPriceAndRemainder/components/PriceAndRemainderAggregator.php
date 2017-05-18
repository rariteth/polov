<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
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
    $totalAmount = $this->getTotalAmount($container);
    $container->setProductAttribute('warehouse_amount', $totalAmount);
    $container->setProductAttribute('dump', $totalAmount > 0 ? ProductDump::AVAILABLE : ProductDump::NOT_AVAILABLE);

    $data = array(
      'product' => $container->getProduct(),
      'productOld' => $container->getRawData(),
      'changed' => $this->isChanged($container)
      //'remainders' => $this->remaindersAggregate->prepareData($container->getRemainders()),
      //'warehouses' => $this->remaindersAggregate->prepareWarehouses($container->getWarehouses())
    );

    return $data;
  }

  protected function isChanged(AggregatorContainer $container)
  {
    if( $price = Arr::get($container->getProduct(), 'price') )
    {
      if( floatval($price) !== floatval($container->getRawData()['price']) )
        return true;
    }

    if( $priceOld = Arr::get($container->getProduct(), 'price_old') )
    {
      if( floatval($priceOld) !== floatval($container->getRawData()['price_old']) )
        return true;
    }

    if( $dump = Arr::get($container->getProduct(), 'dump') )
    {
      if( intval($dump) !== intval($container->getRawData()['dump']) )
        return true;
    }

    if( $warehouseAmount = Arr::get($container->getProduct(), 'warehouse_amount') )
    {
      if( intval($warehouseAmount) !== intval($container->getRawData()['warehouse_amount']) )
        return true;
    }

    return false;
  }

  protected function getTotalAmount(AggregatorContainer $container)
  {
    $totalAmount = 0;

    foreach($container->getRemainders() as $warehouseId => $amount)
    {
      $totalAmount += $amount;
    }

    return $totalAmount;
  }
}