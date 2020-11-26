<?php

namespace argilla\modules\gift\models;

class BGiftGroup extends GiftGroup
{
  use \BackendActiveRecordTrait;

  public function behaviors()
  {
    return array_merge(parent::behaviors(), [
      'FilterListBehavior' => 'backend.modules.filter.components.FilterListBehavior'
    ]);
  }

  public function rules()
  {
    return [
      ['name', 'required'],
      ['description,min_order_sum,visible', 'safe']

    ];
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'min_order_sum' => 'Минимальная сумма заказа',
      'description' => 'Описание'
    ]);
  }
}