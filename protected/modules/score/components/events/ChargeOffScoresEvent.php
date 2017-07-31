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

use Yii;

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
    return DaoScore::CHARGE_FOR_ORDER;
  }

  public function getOrderId()
  {
    return $this->orderId;
  }

  public function getScore()
  {
    return $this->scores;
  }

  protected function setScores(Order $order)
  {
    $this->scores = intval($order->getCustomField('chargeOffScores')) * -1;
  }
}