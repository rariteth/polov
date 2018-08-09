<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace oboima;

use argilla\order\repository\OrderRepository;
use League\Event\AbstractListener;
use League\Event\EventInterface;

class SendOrderTo1cEventHandler extends AbstractListener
{
  /**
   * @param EventInterface $event
   * @param \argilla\order\domains\Order $param
   */
  public function handle(EventInterface $event, $param = null)
  {
    $sendOrder = new SendOrderTo1C();
    $guid = $sendOrder->send($param);
    $param->setExternal($param->getType(), $guid);

    $repository = new OrderRepository();
    $repository->updateOrder($param);
  }
}

