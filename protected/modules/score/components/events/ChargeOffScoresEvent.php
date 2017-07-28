<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\score\components\events;

use argilla\order\domains\Order;

use UserScoreEvent, Yii;

Yii::import('frontend.modules.score.models.UserScoreEvent');

class ChargeOffScoresEvent extends AbstractScoreEvent
{
  protected $scores;

  public function __construct(Order $order)
  {
    $this->orderId = $order->getId();
    $this->setScores($order);
  }

  public function getEventId()
  {
    return UserScoreEvent::CHARGE_FOR_ORDER;
  }

  public function getEventData()
  {
    return $this->orderId;
  }

  public function getScore()
  {
    return $this->scores;
  }

  protected function setScores(Order $order)
  {
    $this->scores = $order->getCustomField('chargeOffScores') * -1;
  }
}