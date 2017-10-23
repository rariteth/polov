<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\set;

use argilla\ext\retailCrm\handlers\RetailCrmOrderEventHandler;
use League\Event\AbstractListener;
use League\Event\EventInterface;

class HookHandlerBeforeRetail extends AbstractListener
{
  /**
   * @param EventInterface $event
   * @param \argilla\order\domains\Order $param
   */
  public function handle(EventInterface $event, $param = null)
  {
    $order = clone $param;

    $setManager = new SetManager();
    $setManager->fillOrder($order);

    $retailCrmHandler = new RetailCrmOrderEventHandler();
    $retailCrmHandler->handle($event, $order);
  }
}