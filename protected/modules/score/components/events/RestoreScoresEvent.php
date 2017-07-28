<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\score\components\events;

use argilla\modules\score\components\DaoScore;
use argilla\order\domains\Order;

use UserScoreEvent, Yii;

Yii::import('frontend.modules.score.models.UserScoreEvent');

class RestoreScoresEvent extends AbstractScoreEvent
{
  protected $orderId;

  protected $userId;

  protected $scores;

  public function __construct(Order $order)
  {
    $this->orderId = $order->getId();
    $this->userId = $order->getBuyer()->getId();
  }

  public function getEventId()
  {
    return UserScoreEvent::RESTORE_FOR_ORDER;
  }

  public function getEventData()
  {
    return $this->orderId;
  }

  public function getScore()
  {
    if( is_null($this->scores) )
    {
      $daoScore = new DaoScore();
      $chargeScoreRecord = $daoScore->getScoreRecord([
        'event_data' => $this->orderId,
        'user_id' => $this->userId,
        'user_score_event_id' => UserScoreEvent::CHARGE_FOR_ORDER
      ]);

      $this->scores = $chargeScoreRecord['scores'] * -1;
    }

    return $this->scores;
  }
}