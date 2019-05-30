<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\sbrf;

use argilla\order\domains\Order;
use League\Event\AbstractListener;
use League\Event\EventInterface;

use Yii;
Yii::import('frontend.share.components.LogService');

class OrderEventHandler extends AbstractListener
{
  /**
   * @param EventInterface $event
   * @param \argilla\order\domains\Order $param
   */
  public function handle(EventInterface $event, $param = null)
  {
    if( Yii::app()->controller->route == 'order/thirdStep')
    {
      /** @var Order $order */
      $order = $param->params['data']['order'];
      if( $order->getPayment()->isEPay() )
      {
        $sbrfService = new SBRFService();
        $sbrfService->setResultMessage();
      }
    }
  }
}