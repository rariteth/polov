<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class TempTableAggregatorConfig extends AbstractAggregatorConfig
{
  const PRODUCT_CONF_SECTION = 'product';

  const ASSIGNMENT_CONF_SECTION = 'assignments';

  public function createProductAggregate()
  {
    return new ProductAggregate($this->getAttributes(self::PRODUCT_CONF_SECTION));
  }

  public function createAssignmentAggregate()
  {
    return new AssignmentAggregate($this->getAttributes(self::ASSIGNMENT_CONF_SECTION));
  }

  public function createParameterAggregate()
  {
    return new ParameterAggregate(new ConfigAttributeList());
  }

  public function crateOfferAggregate()
  {
    return new OfferAggregate(new ConfigAttributeList());
  }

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

  public function addProductAttribute(InterfaceConfigAttribute $configAttribute)
  {
    $this->addAttribute(self::PRODUCT_CONF_SECTION, $configAttribute);
  }

  public function addAssignmentAttribute(InterfaceConfigAttribute $configAttribute)
  {
    $this->addAttribute(self::ASSIGNMENT_CONF_SECTION, $configAttribute);
  }
}