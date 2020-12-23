<?php

namespace argilla\modules\review\models\validation;

use argilla\core\db\activeRecord\validation\AbstractValidation;

class BackendValidation extends AbstractValidation
{
  public function rules(): array
  {
    return [
      ['text', 'required'],
      ['text, author_name, visible, date_time', 'safe']
    ];
  }
}