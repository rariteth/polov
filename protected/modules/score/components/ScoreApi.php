<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\score\components;

use argilla\modules\score\components\events\AbstractScoreEvent;

use argilla\modules\score\components\events\AddScoresForOrderEvent;
use argilla\modules\score\components\events\ChargeOffScoresForOrderEvent;
use argilla\modules\score\components\events\RestoreScoresForOrderEvent;
use RuntimeException, DateTime, DateInterval;

class ScoreApi
{
  private $daysUntilBurn = 90;

  private $daoScore;

  private $userId;

  public function __construct()
  {
    $this->daoScore = new DaoScore();
  }

  public function setUserId($userId)
  {
    $this->userId = $userId;
  }

  public function handleEvent(AbstractScoreEvent $event)
  {
    if( $event instanceof AddScoresForOrderEvent )
      $this->add($event);
    else if( $event instanceof ChargeOffScoresForOrderEvent )
      $this->chargeOff($event);
    else if( $event instanceof RestoreScoresForOrderEvent )
      $this->restore($event);
    else
      throw new RuntimeException('Ошибка! Не извертый class '.get_class($event));
  }

  public function calc(DateTime $date = null)
  {
    $criteria = new \CDbCriteria();
    $criteria->compare('user_id', $this->getUserId());
    $criteria->addCondition('last_date < "'.$date->format('Y-m-d').'"');
    //$criteria->params = [':date' => $date->format('Y-m-d')];

    $data = $this->daoScore->getAllScoreRecords($criteria);

    $receipt = 0;
    foreach($data as $item)
    {
      $receipt += $item['scores'];
    }

    return $data;
  }

  /**
   * Начисление
   *
   * @param AbstractScoreEvent $event
   */
  protected function add(AbstractScoreEvent $event)
  {
    if( empty($event->getScore()) )
      return;

    $date = new DateTime();
    $date->add(new DateInterval('P'.$this->daysUntilBurn.'D'));
    $this->daoScore->add([
      'user_id' => $this->getUserId(),
      'scores' => $event->getScore(),
      'description' => $event->getDescription(),
      'user_score_event_id' => $event->getEventId(),
      'event_data' => $event->getEventData(),
      'last_date' => $date->format('Y-m-d'),
    ]);
  }

  /**
   * Списание
   *
   * @param AbstractScoreEvent $event
   */
  protected function chargeOff(AbstractScoreEvent $event)
  {
    $this->daoScore->add([
      'user_id' => $this->getUserId(),
      'scores' => $event->getScore(),
      'description' => $event->getDescription(),
      'user_score_event_id' => $event->getEventId(),
      'event_data' => $event->getEventData(),
      'last_date' => (new DateTime())->format('Y-m-d'),
    ]);
  }

  /**
   * Снаятие блокировки
   *
   * @param AbstractScoreEvent $event
   */
  protected function restore(AbstractScoreEvent $event)
  {
    $date = new DateTime();
    $date->add(new DateInterval('P'.$this->daysUntilBurn.'D'));
    $this->daoScore->add([
      'user_id' => $this->getUserId(),
      'scores' => $event->getScore(),
      'description' => $event->getDescription(),
      'user_score_event_id' => $event->getEventId(),
      'event_data' => $event->getEventData(),
      'last_date' => $date->format('Y-m-d'),
    ]);
  }

  private function getUserId()
  {
    if( !empty($this->userId) )
      return $this->userId;

    throw new RuntimeException('Ошибка! Не задан userId');
  }
}