<?php

namespace argilla\modules\quiz\models;

class BQuiz extends Quiz
{
  use \BackendActiveRecordTrait;

  public function rules()
  {
    return [
      ['name, description, active', 'safe']
    ];
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'description' => 'Описание',
      'active' => 'Активен'
    ]);
  }
}