<?php

namespace argilla\modules\quiz\models;

use SActiveRecord;

/**
 * Class QuizQuestion
 * @property integer $id
 * @property integer $quiz_id
 * @property integer $position
 * @property string $text
 * @property integer $type
 * @property string $css_style
 * @property string $answers
 * @property string $filter_element
 */
class QuizQuestion extends SActiveRecord
{
  public static $types = [
    0 => 'Чекбокс',
    1 => 'Радио'
  ];

  public function behaviors()
  {
    return array_merge(parent::behaviors(),
      [
        'jsonFieldBehavior' => [
          'class' => \argilla\core\json\JsonFieldBehavior::class,
          'field' => 'answers',
          'uploadPath' => 'f/upload/quiz',
          'imageFields' => ['image']
        ]
      ]);
  }
}