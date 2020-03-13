<?php
namespace argilla\ext\retailCrm\components\api\elements;

class Store
{ 
  /** @var string	{not blank}{length: {max: 255}}}	Название */
  public $name;

  /** @var string	{length: {max: 255}}{email address}}	Email склада */
  public $email;
  
  /** @var string	[store-type-online|store-type-retail|store-type-supplier|store-type-warehouse]	Тип склада */
  public $type;
  
  /** @var string	[available|integer]	Вид остатков на складе */
  public $inventoryType;
  
  /** @var string	{not blank}	Символьный код */
  public $code;
  
  /** @var 	string		Внешний ID */
  public $externalId;

  /** @var string		Идентификатор 1С */
  public  $xmlId;

  /** @var string		Описание склада */
  public  $description;

  /** @var StoreAddress	Адрес склада */
  public  $address;

  /** @var boolean		Статус активности*/
  public  $active;

  /** @var StorePhone 	Телефон склада */
  public  $phone;
}
