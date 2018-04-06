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

use Yii, FileLogManager;
Yii::import('frontend.share.components.FileLogManager');

class OrderEventHandler extends AbstractListener
{
  const ACTION_NAME = 'afterPay';

  /**
   * @param EventInterface $event
   * @param \CEvent $param
   */
  public function handle(EventInterface $event, $param = null)
  {
    if( Yii::app()->controller->route == 'order/thirdStep')
    {
      $logger = new FileLogManager('sbrf.log');
      $logger->showLog = false;
      /**
       * @var \argilla\order\domains\Order $order
       */
      $order = $param->params['data']['order'];

      if( $order->getPayment()->isEPay() )
      {
        try
        {
          $payApi = $this->createPayApi();
          $sbrfOrderId = Yii::app()->request->getQuery('orderId');
          if( Yii::app()->request->getQuery(self::ACTION_NAME) && $sbrfOrderId )
          {
            Yii::app()->params['paymentResultMessage'] = $payApi->getOrderStatusName($sbrfOrderId);
          }
          else
          {
            $settings = \Settings::model()->findByAttributes(['param' => 'epayWithDeliveryPrice']);
            $withDeliveryPrice = !empty($settings->value);
            $payApi->payOrder($order, $withDeliveryPrice);
          }
          $logger->log(Yii::app()->params['paymentResultMessage'].'. Заказ '.$order->getId().'. Заказ SBRF '.$sbrfOrderId);
        }
        catch(\Exception $e)
        {
          Yii::app()->params['paymentResultMessage'] = $e->getMessage();
          $logger->error(Yii::app()->params['paymentResultMessage'].'. Заказ '.$order->getId().'. Заказ SBRF '.$sbrfOrderId);
        }
      }
    }
  }

  /**
   * @return SBRFApi
   */
  private function createPayApi()
  {
    $config = new Config();
    $config->setLogin('pro-uyut-api');
    $config->setPassword('pro-uyut');
    //$config->setDebugMode(true);
    $config->setReturnUrl(Yii::app()->createAbsoluteUrl('order/thirdStep', [self::ACTION_NAME => 1]));
    $config->setDescriptionTemplate('Оплата заказа №{orderId} на сайте '.Yii::app()->name);

    $sbrfApi = new SBRFApi($config);

    return $sbrfApi;
  }
}