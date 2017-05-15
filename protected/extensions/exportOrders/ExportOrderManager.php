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
  /**
   * @var CommerceMLOrder
   */
  protected $order;

  public function __construct()
  {
    $this->order = new CommerceMLOrder();
    $this->order->watchProcess = false;
    $this->order->shortFilePath = 'f/export_to_1c/order/orders_'.date("Y_m_d_H_i_s").'.xml';
    $this->order->charset = CommerceMLOrder::CP1251;

    $this->order->dataProvider = new OrdersDataProvider();
  }

  public function prepareExport()
  {
    $this->order->dataProvider->setStatusProcessing();
  }

  public function export()
  {
    $this->order->build();
  }

  public function render()
  {
    $this->order->render();
  }

  public function finishExport()
  {
    $this->order->dataProvider->setStatusExported();
  }

  public function getFileName()
  {
    return $this->order->shortFilePath;
  }
}