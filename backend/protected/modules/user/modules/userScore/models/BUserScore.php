<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BUserScore model(string $class = __CLASS__)
 *
 * @property string $id
 * @property string $user_score_event_id
 * @property string $user_id
 * @property integer $score
 * @property string $description
 * @property string $date
 *
 * @property BUser $user
 * @property BUserScoreEvent $userScoreEvent
 */
class BUserScore extends BActiveRecord
{
  public $userName;

  public function behaviors()
  {
    return array(
      'dateFilterBehavior' => array(
        'class' => 'DateFilterBehavior',
        'attribute' => 'date',
      )
    );
  }

  public function rules()
  {
    return [
      ['user_id', 'required']
    ];
  }

  public function relations()
  {
    return array(
      'user' => array(self::BELONGS_TO, 'BFrontendUser', 'user_id'),
      'userScoreEvent' => array(self::BELONGS_TO, 'BUserScoreEvent', 'user_score_event_id'),
    );
  }

  public function defaultScope()
  {
    return array(
      'order' => 'date DESC'
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'user_score_event_id' => 'Событие',
      'user_id' => 'Пользователь',
      'score' => 'Баллы',
      'description' => 'Описание',
      'date' => 'Дата',
    ));
  }

  public function getEventName()
  {
    if( empty($this->userScoreEvent) )
      return '';

    return $this->userScoreEvent->name;
  }

  /**
  * @param CDbCriteria $criteria
  *
  * @return CDbCriteria
  */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id, true);
    $criteria->compare('user_score_event_id', $this->user_score_event_id, true);
    $criteria->compare('score', $this->score);
    $criteria->compare('user_id', $this->user_id);
    $criteria->compare('description', $this->description, true);
    $criteria->compare('date', $this->date, true);

    return $criteria;
  }
}