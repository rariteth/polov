<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\sbrf;

use argilla\order\domains\Order;
use argilla\ext\sbrf\api\SBRFApi;
use Yii, LogService;
Yii::import('frontend.share.components.LogService');

class SBRFService
{
  const ACTION_NAME = 'afterPay';

  const ACTION_TYPE = 'type';

  const ACTION_TYPE_SUCCESS = 'success';

  const ACTION_TYPE_FAIL = 'fail';

  /**
   * @var LogService
   */
  private $logger;

  /**
   * @var SBRFApi
   */
  private $api;

  /**
   * @var string
   */
  private $resultType;

  public function __construct()
  {
    $this->logger = new LogService('sbrf.log');
    $this->logger->showLog = false;
    $this->api = new SBRFApi($this->createConfig());
  }

  public function getPaymentUrl(Order $order)
  {
    if( !$order->getPayment()->isEPay() )
      return null;

    try
    {
      $settings = \Settings::model()->findByAttributes(['param' => 'epayWithDeliveryPrice']);
      $withDeliveryPrice = !empty($settings->value);
      //\Yii::app()->request->redirect($this->api->getPaymentUrl($order, $withDeliveryPrice));
      return $this->api->getPaymentUrl($order, $withDeliveryPrice);
    }
    catch(\Exception $e)
    {
      $this->logger->error($e->getMessage().'. Заказ '.$order->getId());
      //throw $e;
    }
  }

  public function setResultMessage()
  {
    try
    {
      $sbrfOrderId = Yii::app()->request->getQuery('orderId');
      $this->resultType = Yii::app()->request->getQuery(self::ACTION_TYPE); //  self::ACTION_TYPE_SUCCESS или self::ACTION_TYPE_FAIL
      if( Yii::app()->request->getQuery(self::ACTION_NAME) && $sbrfOrderId )
      {
        Yii::app()->params['paymentResultMessage'] = $this->api->getOrderInfo($sbrfOrderId)->getOrderStatus()->getStatusName();
        $this->logger->log(Yii::app()->params['paymentResultMessage'].' Заказ SBRF '.$sbrfOrderId);
      }
    }
    catch(\Exception $e)
    {
      Yii::app()->params['paymentResultMessage'] = $e->getMessage();
      $this->logger->error(Yii::app()->params['paymentResultMessage'].' Заказ SBRF '.$sbrfOrderId);
    }
  }

  public function getResultType()
  {
    return $this->resultType;
  }

  public function hasResult()
  {
    return !is_null($this->resultType);
  }

  public function isActionSuccess()
  {
    return $this->hasResult() && self::ACTION_TYPE_SUCCESS == $this->resultType;
  }

  public function isActionFail()
  {
    return $this->hasResult() && self::ACTION_TYPE_FAIL == $this->resultType;
  }

  /**
   * @return Config
   */
  private function createConfig()
  {
    $config = new Config();
    $config->setLogin(env('SBERBANK_LOGIN'));
    $config->setPassword(env('SBERBANK_PASSWORD'));
    $config->setDebugMode(env('SBERBANK_DEBUG'));
    $config->setReturnUrl(Yii::app()->createAbsoluteUrl('order/thirdStep', [self::ACTION_NAME => 1, self::ACTION_TYPE => self::ACTION_TYPE_SUCCESS]));
    $config->setFailUrl(Yii::app()->createAbsoluteUrl('order/thirdStep', [self::ACTION_NAME => 1, self::ACTION_TYPE => self::ACTION_TYPE_FAIL]));
    $config->setDescriptionTemplate('Оплата заказа №{orderId} на сайте '.Yii::app()->name);

    return $config;
  }
}
