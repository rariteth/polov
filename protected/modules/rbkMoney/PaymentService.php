<?php
namespace argilla\modules\rbkMoney;

use argilla\modules\rbkMoney\api\RbkMoneyApi;
use argilla\order\entity\Order;
use Yii, LogService;

Yii::import('share.components.LogService');

class PaymentService
{
  /** @var LogService  */
  private $logger;

  private $api;

  /**
   * PaymentService constructor.
   * @throws \CException
   */
  public function __construct()
  {
    $this->logger = new LogService('rbkmoney.log');
    $this->api = new RbkMoneyApi();
  }

  public function getPaymentUrl(Order $order)
  {
/*    if( !$order->getPayment()->isEPay() )
      return null;*/

    try
    {
      //\Yii::app()->request->redirect($this->api->getPaymentUrl($order, $withDeliveryPrice));
      return $this->api->createInvoice($order);
    }
    catch(\Exception $e)
    {
      $this->logger->error($e->getMessage().'. Заказ '.$order->getId());
      //throw $e;
    }
  }
}