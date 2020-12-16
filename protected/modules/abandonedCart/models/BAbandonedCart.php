<?php

namespace argilla\modules\abandonedCart\models;

use BackendActiveRecordTrait;

class BAbandonedCart extends AbandonedCart
{
  use BackendActiveRecordTrait;

  public function rules()
  {
    return [
      array('code_id, header', 'required'),
      array('header', 'length', 'max' => 255),
      array('enabled', 'numerical', 'integerOnly' => true),
      array('text,time, time_show', 'safe'),
    ];
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'header' => 'Заголовок',
      'text' => 'Текст',
      'code_id' => 'Промо код',
      'enabled' => 'Включена'
    ]);
  }
}