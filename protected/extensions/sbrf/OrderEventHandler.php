<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\sbrf;

use League\Event\AbstractListener;
use League\Event\EventInterface;
use Yii;

class OrderEventHandler extends AbstractListener
{
  /**
   * @param EventInterface $event
   * @param \CEvent $param
   */
  public function handle(EventInterface $event, $param = null)
  {
    if( Yii::app()->controller->route == 'order/thirdStep')
    {
      /**
       * @var \argilla\order\domains\Order $order
       */
      $order = $param->params['data']['order'];
      if( $order->getPayment()->isEPay() )
        $this->doPay($order);
    }
  }

  private function doPay($order)
  {
    $sbrfApi = new SBRFApi();
    $sbrfApi->payOrder($order);
  }
}