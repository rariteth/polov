<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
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
    $data = array(
      'offer' => $container->getRawData(),
      'remainders' => $this->remaindersAggregate->prepareData($container->getRemainders()),
      //'warehouses' => $this->remaindersAggregate->prepareWarehouses($container->getWarehouses())
    );

    return $data;
  }
}