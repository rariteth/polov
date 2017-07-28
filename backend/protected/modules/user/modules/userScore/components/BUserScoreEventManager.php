<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.modules.user.modules.userScore.models.*');
/**
 * Class BUserScoreEventManager
 */
class BUserScoreEventManager extends CComponent
{
  protected static $instance;

  public static function instance()
  {
    if( is_null(self::$instance) )
    {
      self::$instance = new BUserScoreEventManager();
    }

    return self::$instance;
  }

  public function riseEventChangeOrderStatus(BOrder $order)
  {
    if( $this->isDeliveredFirstOrder($order) )
    {
      if( $invite = $this->getUserInviteByOrder($order)  )
      {
        $this->riseEventActivateInvite($order->id, $invite->invite_form_user_id, BUserScoreEvent::EVENT_INVITE_FROM);
        $this->riseEventActivateInvite($order->id, $invite->invite_to_user_id, BUserScoreEvent::EVENT_INVITE_TO);
        $invite->used = 1;
        $invite->save();
      }
    }
  }

  private function riseEventActivateInvite($orderId, $userId, $eventId)
  {
    /**
     * @var BUserScoreEvent $event
     */
    $event = BUserScoreEvent::model()->getEvent($eventId);
    if( !$event->visible )
      return;

    $score = new BUserScore();
    $score->user_id = $userId;
    $score->user_score_event_id = $event->id;
    $score->description = ViewHelper::replace($event->description, array('orderId' => $orderId));
    $score->scores = $event->scores;
    $score->save();
  }

  protected function isDeliveredFirstOrder(BOrder $order)
  {
    if( !empty($order->user_id) && $order->status_id == BOrderStatus::STATUS_DELIVERED )
    {
      if( BOrder::model()->count('user_id = :user_id', array(':user_id' => $order->user_id)) == 1 )
      {
        return true;
      }
    }

    return false;
  }
}