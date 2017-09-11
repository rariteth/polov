<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\score\components\events;

use argilla\modules\score\components\DaoScore;

use Yii, DateTime, DateInterval;

class CorrectByManagerEvent extends AbstractScoreEvent
{
  protected $score;

  protected $description;

  public function __construct($score, $description)
  {
    $this->description = $description;
    $this->score = intval($score);
  }

  public function getDescription()
  {
    return $this->description;
  }

  public function getEventId()
  {
    return DaoScore::CORRECTED_BY_MANAGER;
  }

  public function getOrderId()
  {
    return null;
  }

  public function getScore()
  {
    return $this->score;
  }

  public function getDate()
  {
    $date = new DateTime();

    if( $this->score >= 0 )
      $date->add(new DateInterval('P'.$this->getScoreApi()->daysUntilBurn.'D'));

    return $date->format('Y-m-d');
  }
}