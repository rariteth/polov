<?php

namespace argilla\modules\review\models;

use argilla\modules\review\models\validation\BackendValidation;
use argilla\share\behaviors\DateTimeBehavior;

class BReview extends Review
{
  use \BackendActiveRecordTrait;

  public $validation = BackendValidation::class;

  public function behaviors()
  {
    return [
      'dateTimeBehavior' => [
        'class' => DateTimeBehavior::class,
        'dateTimeAttribute' => 'date_time'
      ],
      'dateTimeFilterBehavior' => [
        'class' => \argilla\share\behaviors\DateTimeFilterBehavior::class,
        'attribute' => 'date_time',
      ]
    ];
  }

  public function defaultScope()
  {
    return [
      'order' => 'date_time DESC'
    ];
  }
}