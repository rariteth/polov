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

use PriceHelper, Arr, UserScoreEvent, ViewHelper, Yii;

Yii::import('frontend.modules.score.models.UserScoreEvent');

class RestoreScoresForOrderEvent extends AbstractScoreEvent
{
  protected $orderId;

  public function __construct(Order $order)
  {
    $this->orderId = $order->getId();
    $daoScore = new DaoScore();
    $chargeScoreRecord = $daoScore->getScoreRecord([
      'event_data' => $this->orderId,
      'user_id' => $order->getBuyer()->getId(),
      'user_score_event_id' => UserScoreEvent::CHARGE_FOR_ORDER
    ]);

    $this->scores = $chargeScoreRecord['scores'] * -1;
    $event = $this->getScoreEvent();
    $this->templateDescription = $event->description;
  }

  public function getEventId()
  {
    return UserScoreEvent::RESTORE_FOR_ORDER;
  }

  public function getEventData()
  {
    return $this->orderId;
  }

  public function getDescription()
  {
    return ViewHelper::replace($this->templateDescription, ['orderId' => $this->getEventData()]);
  }

  public function getScore()
  {
    return $this->scores;
  }
}