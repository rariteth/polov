<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class ShowUserScoreBehavior
 * @property BFrontendUser $owner
 */
class ShowUserScoreBehavior extends SBehavior
{
  public function getScore()
  {
    if( empty($this->owner->profile) )
      return '';

    if( empty($this->owner->profile->score) )
      return '0';

    $url = Yii::app()->createUrl('user/userScore/userScore/index', ['BUserScore[user_id]' => $this->owner->id]);

    return CHtml::link($this->owner->profile->score, $url, ['target' => '_blank']);
  }

  public function getBurnOffDate()
  {
    if( empty($this->owner->profile) )
      return '';

    if( empty($this->owner->profile->date_burn_score) )
      return '';

    return DateTime::createFromFormat("Y-m-d", $this->owner->profile->date_burn_score)->format('d.m.Y');
  }
}