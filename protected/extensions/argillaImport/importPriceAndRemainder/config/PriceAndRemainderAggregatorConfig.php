<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class PriceAndRemainderAggregatorConfig extends AbstractAggregatorConfig
{
  public function createRemaindersAggregate()
  {
    $configAttributeList = new ConfigAttributeList();
    $configAttributeList->addConfigAttribute(new ConfigAttribute('product_sync_id', 'product_id'));
    $configAttributeList->addConfigAttribute(new ConfigAttribute('offer_sync_id', 'offer_id'));
    $configAttributeList->addConfigAttribute(new ConfigAttribute('warehouse_sync_id', 'warehouse_id'));
    $configAttributeList->addConfigAttribute(new ConfigAttribute('amount', 'amount'));

    $remainderAggregate = new RemaindersAggregate($configAttributeList);

    $configAttributeList = new ConfigAttributeList();
    $configAttributeList->addConfigAttribute(new ConfigAttribute('sync_id', 'id'));
    $configAttributeList->addConfigAttribute(new ConfigAttribute('name', 'name'));
    $remainderAggregate->setWarehouseAttributeList($configAttributeList);

    return $remainderAggregate;
  }
}