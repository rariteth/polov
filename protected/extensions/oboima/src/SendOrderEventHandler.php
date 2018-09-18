<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace oboima;

use argilla\order\domains\Order;
use argilla\order\repository\OrderRepository;
use League\Event\AbstractListener;
use League\Event\EventInterface;
use oboima\api\OboimaApi;

class SendOrderEventHandler extends AbstractListener
{
  /**
   * @param EventInterface $event
   * @param Order $param
   */
  public function handle(EventInterface $event, $param = null)
  {
    /** @var Order $order */
    $order = $param;

    $api = OboimaApi::getInstance();
    $guid = $api->exportOrderTo1C($order);
    $order->setExternalId($guid);
    $order->setCustomField('number', $guid);

    $repository = new OrderRepository();
    $repository->updateOrder($order);
  }
}

