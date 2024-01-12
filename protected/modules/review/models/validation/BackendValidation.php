<?php

namespace argilla\modules\review\models\validation;

use argilla\core\db\activeRecord\validation\AbstractValidation;

class BackendValidation extends AbstractValidation
{
  public function rules(): array
  {
    return [
      ['text', 'required'],
      ['author_name, author_email', 'length', 'max' => 255],
      ['author_email', 'email'],
      ['text, text_negative, text_positive, date_time, regular_expression, regular_url', 'safe'],
      ['visible, rating, like, dislike, regular_expression', 'numerical', 'integerOnly' => true],
    ];
  }
}