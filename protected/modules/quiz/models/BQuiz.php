<?php

namespace argilla\modules\quiz\models;

use SUriValidator;
use Yii;

class BQuiz extends Quiz
{
  use \BackendActiveRecordTrait;

  public function rules()
  {
    return [
      ['name, url', 'required'],
      ['url', 'unique'],
      ['url', SUriValidator::class],
      //['url', 'filter' => [Yii::app()->format, 'trim']],
      //['url', 'filter', 'filter' => [Yii::app()->format, 'toLower']],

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