<?php

namespace argilla\modules\quiz\models;

use argilla\core\json\JsonField;

class BQuizQuestion extends QuizQuestion
{
  use \BackendActiveRecordTrait;

  public function rules()
  {
    return [
      ['quiz_id, position, text, type, css_style, answers, filter_element', 'safe']
    ];
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'css_style' => 'Css class',
      'filter_element' => 'Элемент фильтра',
      'text' => 'Вопрос'
    ]);
  }

  public function getAnswers()
  {
    return $this->answers;
  }
}