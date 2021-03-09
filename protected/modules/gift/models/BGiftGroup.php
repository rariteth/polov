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
      ['url', 'length', 'max' => 255],
      ['market_xml, for_all_products','numerical'],
      ['description,min_order_sum,visible', 'safe']
    ];
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'min_order_sum' => 'Минимальная сумма заказа',
      'description' => 'Описание',
      'market_xml' => 'Выгружить в маркет',
      'url' => 'Ссылка на страницу с полными текстом',
      'for_all_products' => 'Для всех продуктов'
    ]);
  }
}