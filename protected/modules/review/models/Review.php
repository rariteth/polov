<?php

namespace argilla\modules\review\models;

/**
 * Class Review
 * @property integer $id
 * @property string $author_name
 * @property string $author_email
 * @property string $date_time
 * @property string $text
 * @property string $text_positive
 * @property string $text_negative
 * @property string $model
 * @property string $model_id
 * @property string $url
 * @property string $properties
 * @property integer $visible
 * @property integer $rating
 * @property integer $like
 * @property integer $dislike
 */
class Review extends \SActiveRecord
{
  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'date_time' => 'Дата',
      'author_name' => 'Имя автора',
      'author_email' => 'E-mail автора',
      'rating' => 'Рейтинг',
      'like' => 'Нравится',
      'dislike' => 'Не нравится',
      'text' => 'Отзыв',
      'text_positive' => 'Достоинства',
      'text_negative' => 'Недостатки',
      'regular_url' => 'Url размещения',
      'regular_expression' => 'Регулярное выражение',
    ]);
  }

  public function getDateTime(): \DateTime
  {
    return \DateTime::createFromFormat('Y-m-d H:i:s', $this->date_time);
  }

  /**
   * @link http://www.unicode.org/reports/tr35/tr35-dates.html#Date_Format_Patterns
   * @param string $format
   *
   * @return string
   */
  public function getYiiDateTime($format = 'dd.MM.y, eeee')
  {
    return \Yii::app()->locale->dateFormatter->format($format, $this->getDateTime()->getTimestamp());
  }
}