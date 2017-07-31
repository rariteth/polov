<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\score\handlers;

use argilla\modules\score\components\events\ChargeOffScoresEvent;
use argilla\modules\score\components\ScoreApi;

use League\Event\AbstractListener;
use League\Event\EventInterface;
use argilla\order\domains\Order;

class ScoreCreateOrderEventHandler extends AbstractListener
{
  /**
   * @param EventInterface $event
   * @param Order $param
   */
  public function handle(EventInterface $event, $param = null)
  {
    /**
     * @var Order $order
     */
    $order = $param;

    if( !$order->getBuyer()->getId() )
      return;

    if( !$order->getCustomField('chargeOffScores') )
      return;

    $scoreApi = new ScoreApi();
    $scoreApi->setUserId($order->getBuyer()->getId());
    $scoreApi->handleEvent(new ChargeOffScoresEvent($order));
    $scoreApi->setSpendScore(0, 0);
  }
}