<?php

namespace argilla\modules\review\models\validation;

use argilla\core\db\activeRecord\validation\AbstractValidation;

class PositiveNegativeRatingValidation extends AbstractValidation
{
  public function rules(): array
  {
    return [
      ['text, author_name', 'required'],
      ['author_name, author_email', 'length', 'max' => 255],
      ['author_email', 'email'],
      ['text, text_negative, text_positive, date_time, regular_url', 'safe'],
      ['rating', 'numerical', 'integerOnly' => true],
      ['model, model_id, url', 'length', 'max' => 255],
    ];
  }

}