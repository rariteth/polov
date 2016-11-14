<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.creditSystem.CreditSystem');
Yii::import('frontend.extensions.creditSystem.components.base.*');

use argilla\ext\order\repository\OrderRepository;

class CreditSystemEventHandler extends \League\Event\AbstractListener
{
  /**
   * @param \League\Event\EventInterface $event
   * @param \CEvent $param
   */
  public function handle(\League\Event\EventInterface $event, $param = null)
  {
    $controller = $param->sender;
    if( $controller->route !== 'order/thirdStep' )
      return;

    if( !($orderId = Arr::get($param->params['data'], 'orderId')) )
      throw new RuntimeException('Не задан номер заказа');

    $orderRepository = new OrderRepository();
    if( !($order = $orderRepository->getOrderById($orderId)) )
      throw new RuntimeException('Не удалось найти заказ с номером '.$orderId);

    if( !$order->getPayment()->isCredit() )
      return;

    switch($order->getPayment()->getTypeId())
    {
      case \argilla\ext\order\domains\Payment::BUY_ON_CREDIT:
        $creditSystem = CreditSystem::BUY_ON_CREDIT;
      break;

      case \argilla\ext\order\domains\Payment::RUSSIAN_STANDARD:
        $creditSystem = CreditSystem::RUSSIAN_STANDARD;
      break;

      case \argilla\ext\order\domains\Payment::DIRECT_CREDIT:
        $creditSystem = CreditSystem::DIRECT_CREDIT;
      break;
    }

    $factory = new CreditSystemFactory();
    $creditSystem = $factory->create($creditSystem);
    $creditSystem->setOrder(new PayableOrder($orderId));
    $creditSystem->render();
  }
}