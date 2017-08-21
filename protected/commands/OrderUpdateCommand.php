<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.*');
Yii::import('frontend.share.helpers.*');

use argilla\order\repository\OrderRepository;

class OrderUpdateCommand extends CConsoleCommand
{
  public function actionIndex($id)
  {
    $repository = new OrderRepository();

    if( !($order = $repository->getOrderById($id)) )
      throw new RuntimeException('Не удалось найти заказ с id = '.$id);

    Yii::app()->eventManager->trigger(EventManager::ORDER_AFTER_UPDATE, new CEvent(null, ['order' => $order, 'oldOrder' => $order]));
  }
}