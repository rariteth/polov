<?php

namespace argilla\modules\review\models;

/**
 * Class Review
 * @property integer $id
 * @property string $author_name
 * @property string $date_time
 * @property string $text
 * @property string $model
 * @property string $model_id
 * @property string $url
 * @property string $properties
 * @property integer $visible
 */
class Review extends \SActiveRecord
{
  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'date_time' => 'Дата',
      'author_name' => 'Имя автора'
    ]);
  }

  public function getDateTime(): \DateTime
  {
    return \DateTime::createFromFormat('Y-m-d H:i:s', $this->date_time);
  }
}