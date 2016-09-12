<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
//Yii::import('frontend.share.behaviors.*');
Yii::import('frontend.components.commerceML.order.*');
Yii::import('frontend.extensions.exportOrders.commerceML.*');
Yii::import('frontend.extensions.exportOrders.data.*');

/**
 * Class ExportOrderManager
 */
class ExportOrderManager
{
  public function exportOrders()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('id', 113);

    $order = new CommerceMLOrder();
    $order->filePath = 'f/orders/orders_'.date("Y_m_d_H_i_s").'.xml';
    $order->dataProvider = new OrdersDataProvider($criteria);
    $order->build();
  }
}