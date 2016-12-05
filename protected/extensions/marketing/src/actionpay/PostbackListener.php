<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\marketing\actionpay;

use GuzzleHttp\Client;
use League\Event\AbstractListener;
use League\Event\EventInterface;

use argilla\order\domains\Order;

class PostbackListener extends AbstractListener
{
  private $key = 'oViHlWiTCGulBrWZ';

  private $ip = '88.212.240.220';

  public function handle(EventInterface $event, $param = null)
  {
    /** @var Order $order */
    $order = $param->params['order'];

    if($order->getType() !== Order::TYPE_ACTIONPAY && (!$order->isCanceled() || !$order->isCompleted()))
      return false;

    $query = [
      'key' => $this->key,
      'aim' => '6335',
      'status' => $order->isCompleted() ? 'accept' : 'reject',
      'actionpay' => $order->getExternalId(),
      'apid' => $order->getId(),
      'price' => $order->getSum(),
      'ip' => $this->ip,
    ];


    try
    {
      $client = new Client([
        'base_uri' => 'http://n.actionpay.ru',
      ]);
      $response = $client->request('GET', 'status', ['query' => $query]);
    }
    catch( \Exception $e )
    {

    }
  }
}