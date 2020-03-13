<?php

namespace argilla\modules\remainder\models;

use BackendActiveRecordTrait;

/**
 * Class BWarehouse
 */
class BWarehouse extends Warehouse
{
  use BackendActiveRecordTrait;

  public function defaultScope()
  {
    return [];
  }

  public function rules()
  {
    return [
      ['sync_id, name', 'required'],
      ['position, show_for_user', 'numerical'],
      ['name, name_site, address', 'safe'],
      ['email', 'email'],
      ['time_work, delivery_days, phones, coordinates, email, contact_person', 'safe'],
      ['city_id', 'numerical']
    ];
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'sync_id' => 'ID(Внешный)',
      'show_for_user' => 'Показывать пользователям',
      'name' => 'Название',
      'name_site' => 'Название для сайта',
      'time_work' => 'Вермя работы',
      'delivery_days' => 'Доставка',
      'phones' => 'Телефон',
      'coordinates' => 'Координаты',
      'city_id' => 'Город',
      'contact_person' => 'Контактное лицо'
    ]);
  }
}