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
Yii::import('frontend.extensions.exportOrders.interface.IOrderXmlBuilder');

/**
 * Class ExportOrderManager
 */
class ExportOrderManager
{
  /**
   * @var AbstractXmlBuilder
   */
  protected $orderXmlBuilder;

  /**
   * @var OrdersDataProvider
   */
  protected $orderDataProvider;

  protected $fileName;

  public function __construct()
  {
    $this->orderDataProvider = new OrdersDataProvider();
  }

  public function setOrderXmlBuilder(AbstractXmlBuilder $orderXmlBuilder)
  {
    $this->fileName = 'orders_'.date("Y_m_d_H_i_s").'.xml';

    $this->orderXmlBuilder = $orderXmlBuilder;
    $this->orderXmlBuilder->watchProcess = false;
    $this->orderXmlBuilder->setFilePath('f/exchange_1c/orders/export/'.$this->fileName);
    $this->orderXmlBuilder->charset = CommerceMLOrder::CP1251;
    $this->orderXmlBuilder->setDataProvider($this->orderDataProvider);
  }

  public function prepareExport()
  {
    $this->orderDataProvider->setStatusProcessing();
  }

  public function export()
  {
    $this->orderXmlBuilder->build();
  }

  public function render()
  {
    $this->orderXmlBuilder->render();
  }

  public function finishExport()
  {
    $this->orderDataProvider->setStatusExported();
  }

  public function getFileName()
  {
    return $this->fileName;
  }
}