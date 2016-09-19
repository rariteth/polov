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
    return new TempTableOfferAggregate(new ConfigAttributeList());
  }

  public function cutProductPropertiesConfig()
  {
    return [
      'name_site' => 'af4a39c0-ad29-11e4-80fc-448a5b5dd583', // Наименование_сайт
      'name_1c' => '655cef65-3819-11e4-80dc-6805ca04632d', // Номенклатура_сайта
      'name_market' => 'c14a5248-bd9b-11e4-80fc-448a5b5dd583', // Модель_Маркет
      'model' => '6a5a9b9d-5502-11e4-80f8-448a5b5dd583',
      'novelty' => 'f23a2cb9-5502-11e4-80f8-448a5b5dd583', //Новинка
      'hit' => 'fd07f0de-5502-11e4-80f8-448a5b5dd583', //Хит_продаж
      'sale' => '18d6fadc-5503-11e4-80f8-448a5b5dd583', //Распродажа
      'action' => '218d9e8f-5503-11e4-80f8-448a5b5dd583',  //Акция
      'gift' => '341bd238-5503-11e4-80f8-448a5b5dd583'  //Подарок
    ];
  }

  public function cutProductAssignmentsConfig()
  {
    return [
      'year' => 'ac60909c-585e-11e4-80f9-448a5b5dd583'
    ];
  }

  public function cutOfferPropertiesConfig()
  {
    return [
      'articul' => 'c421bc21-4005-11e4-80ef-448a5b5dd583'
    ];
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