<?php

namespace argilla\ext\retailCrm\components\api\elements;

class StoreAddress
{
  /** @var  string    Индекс */
  public $index;

  /** @var string    ISO код страны (ISO 3166-1 alpha-2) */
  public $countryIso;
  /** @var string    Регион */
  public $region;

  /** @var integer    Идентификатор региона в Geohelper */
  public $regionI;

  /** @var  string    Город */
  public $city;

  /** @var integer    Идентификатор города в Geohelper */
  public $cityId;

  /** @var string    Тип населенного пункта */
  public $cityType;

  /** @var string    Улица */
  public $street;
  /** @var integer    Идентификатор улицы в Geohelper */
  public $streetId;

  /** @var string    Тип улицы */
  public $streetType;

  /** @var string    Дом */
  public $building;

  /** @var string    Номер квартиры/офиса */
  public $flat;

  /** @var string    Код домофона */
  public $intercomCode;

  /** @var integer    Этаж */
  public $floor;

  /** @var integer    Подъезд */
  public $block;

  /** @var string    Строение/корпус */
  public $house;

  /** @var string    Метро */
  public $metro;

  /** @var string    Примечания к адресу */
  public $notes;

  /** @var string    Адрес в текстовом виде */
  public $text;

  /** @var  Coordinates   Координаты точки */
  public $coordinates;
}