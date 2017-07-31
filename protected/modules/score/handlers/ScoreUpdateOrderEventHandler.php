<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\score\handlers;

use argilla\modules\score\components\events\CorrectChargedOffScoreEvent;
use argilla\modules\score\components\events\RestoreAddedScoreEvent;
use argilla\modules\score\components\ScoreApi;
use argilla\modules\score\components\events\AddScoreEvent;
use argilla\modules\score\components\events\RestoreChargedOffScoreEvent;

use argilla\order\domains\Status;
use League\Event\AbstractListener;
use League\Event\EventInterface;
use argilla\order\domains\Order;

class ScoreUpdateOrderEventHandler extends AbstractListener
{
  /**
   * @param EventInterface $event
   * @param Callback $param
   */
  public function handle(EventInterface $event, $param = null)
  {
    /**
     * @var Order $order
     * @var Order $oldOrder
     */
    $order = $param->params['order'];
    $oldOrder = $param->params['oldOrder'];

    if( !($userId = $order->getBuyer()->getId()) )
      return;

    if( $order->getStatus()->getId() == $oldOrder->getStatus()->getId() )
      return;

    $scoreApi = new ScoreApi();
    $scoreApi->setUserId($userId);

    if( $order->getStatus()->getId() == Status::ORDER_STATUS_COMPLETE )
    {
      $scoreApi->handleEvent(new CorrectChargedOffScoreEvent($order));
      $scoreApi->handleEvent(new AddScoreEvent($order));
    }
    else if( $order->getStatus()->getId() == Status::ORDER_STATUS_CANCEL )
    {
      $scoreApi->handleEvent(new RestoreChargedOffScoreEvent($order));
      $scoreApi->handleEvent(new RestoreAddedScoreEvent($order));
    }
  }
}