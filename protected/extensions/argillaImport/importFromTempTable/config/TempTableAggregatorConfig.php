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
      'af4a39c0-ad29-11e4-80fc-448a5b5dd583' => 'name_site', // Наименование_сайт
      '655cef65-3819-11e4-80dc-6805ca04632d' => 'name_1c', // Номенклатура_сайта
      'c14a5248-bd9b-11e4-80fc-448a5b5dd583' => 'name_market', // Модель_Маркет
      '6a5a9b9d-5502-11e4-80f8-448a5b5dd583' => 'model',
      'f23a2cb9-5502-11e4-80f8-448a5b5dd583' => 'novelty', //Новинка
      'fd07f0de-5502-11e4-80f8-448a5b5dd583' => 'hit', //Хит_продаж
      '18d6fadc-5503-11e4-80f8-448a5b5dd583' => 'sale', //Распродажа
      '218d9e8f-5503-11e4-80f8-448a5b5dd583' =>'action',  //Акция
      '341bd238-5503-11e4-80f8-448a5b5dd583' => 'gift'  //Подарок
    ];
  }

  public function cutProductAssignmentsConfig()
  {
    return [
      'ac60909c-585e-11e4-80f9-448a5b5dd583' => 'year',
      'ca4e1e75-7c5e-11e4-80fc-448a5b5dd583' => 'brand', // Вело бренд
      '52c9b474-806e-11e4-80fc-448a5b5dd583' => 'brand', // Бренд Фитнес
      '700e26bc-ee7f-11e4-8113-448a5b5dd583' => 'brand', // Бренд АО
      'c8ceeb47-ee72-11e4-8113-448a5b5dd583' => 'brand', // Бренд Туризм
    ];
  }

  public function cutOfferPropertiesConfig()
  {
    return [
      'c421bc21-4005-11e4-80ef-448a5b5dd583' => 'articul',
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