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

  public function addProductAttribute(InterfaceConfigAttribute $configAttribute)
  {
    $this->addAttribute(self::PRODUCT_CONF_SECTION, $configAttribute);
  }

  public function addAssignmentAttribute(InterfaceConfigAttribute $configAttribute)
  {
    $this->addAttribute(self::ASSIGNMENT_CONF_SECTION, $configAttribute);
  }
}