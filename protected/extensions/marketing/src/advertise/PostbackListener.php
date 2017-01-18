<?php
namespace argilla\marketing\advertise;

use GuzzleHttp\Client;
use League\Event\AbstractListener;
use League\Event\EventInterface;
use argilla\order\domains\Order;

\Yii::import('frontend.share.helpers.ViewHelper');

/**
 * Class PostbackListener
 * @package argilla\marketing\advertise
 * @link https://advertise.ru/static/docs/AdvertiseIntegration.pdf
 */
class PostbackListener extends AbstractListener
{
  //1 - действие «принято» (будет оплачено рекламодателем);
  const STATUS_SUCCESS = 1;

  // 2 - действие «в обработке» (начальный статус действия, никаких изменений сделано не будет);
  const STATUS_CONFIRMED = 2;

  // 3 - действие «отклонено» (действие не будет оплачено рекламодателем).
  const STATUS_CANCELED = 3;

  private $baseUrl = 'http://datatracking.ru/action_status/{tracking}/';

  private $token = '54a3968c07ee6232c5e2501a34fe78e5';

  private $tracking = '1c2013f7de0e426b';

  /**
   * @param EventInterface $event
   * @param null|\CEvent $param
   *
   * @return bool
   */
  public function handle(EventInterface $event, $param = null)
  {
    /** @var Order $order */
    $order = $param->params['order'];

    if($order->getType() !== Order::TYPE_ADVERTISE && (!$order->isCanceled() || !$order->isCompleted()))
      return false;

    $this->sendData($order);

    return true;
  }

  private function sendData(Order $order)
  {
    $query = [
      'token' => $this->token,
      'uid' => $order->getExternalId(),
      'status' => $this->getStatus($order),
      'order_id' => $order->getId(),
      'amount' => $order->getSum(),
      //'comment' => ''
    ];

    try
    {
      $client = new Client(['base_uri' => \ViewHelper::replace($this->baseUrl, ['tracking' => $this->tracking])]);
      $client->request('GET', 'status', ['query' => $query]);
    }
    catch( \Exception $e )
    {
    }
  }

  private function getStatus(Order $order)
  {
    if( $order->isCanceled())
    {
      return self::STATUS_CANCELED;
    }
    else if( $order->isCompleted() )
    {
      return self::STATUS_SUCCESS;
    }
    else
    {
      return self::STATUS_CONFIRMED;
    }
  }
}