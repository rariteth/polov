<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.creditSystem.components.base.CreditSystemFactory');

use argilla\order\repository\OrderRepository;

/**
 * Class CreditController
 */
class CreditController extends FController
{
  public function actionIndex($creditSystemType, $encryptedOrderId)
  {
    try
    {
      if( !($orderId = Utils::decrypt($encryptedOrderId)) )
        throw new RuntimeException('Не удалось найти id заказа');

      $orderRepository = new OrderRepository();
      $order = $orderRepository->getOrderById($orderId);

      $factory = new CreditSystemFactory();
      $creditSystem = $factory->create($creditSystemType);
      $creditSystem->setOrder($order);
      $content = $creditSystem->render();
      $name = $creditSystem->getName();
    }
    catch(Exception $e)
    {
      $content = 'Ошибка: '.$e->getMessage();
      $name = '';
    }

    $this->render('frontend.extensions.creditSystem.views.view', ['name' => $name, 'content' => $content]);
  }
}