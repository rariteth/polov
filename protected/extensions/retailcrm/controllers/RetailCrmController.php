<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */

use argilla\core\debug\requestTracer\RequestTracer;
use argilla\ext\retailCrm\components\RetailCrmXml;
use argilla\ext\retailCrm\components\RetailCrmOrderManager;
use argilla\ext\retailCrm\components\api\RetailCrmApi;

/**
 * Class RetailCrmController
 */
class RetailCrmController extends FController
{
  /** @var RequestTracer */
  private $tracer;

  public function init()
  {
    parent::init();
    $this->tracer = new RequestTracer('retailcrm_request_trace.log');
  }


  protected function beforeAction($action)
  {
    if( env('RETAILCRM_TRACE', false) )
      $this->tracer->trace();

    return parent::beforeAction($action);
  }

  public function actionIcml()
  {
    Utils::yiiLogDisabled();

    $retailCrmXml = new RetailCrmXml();
    $retailCrmXml->buildXml();
    $retailCrmXml->renderXml();
  }

  /**
   * @throws CException
   */
  public function actionRefreshOrder()
  {
    if( $retailOrderId = Yii::app()->request->getParam('id') )
    {
      $retailCrmApi = new RetailCrmApi();
      $statusList = $retailCrmApi->getStatusList();
      if( $orders = $retailCrmApi->getOrders(['ids' => [$retailOrderId]]) )
      {
        $retailCrmApi->getLogger()->log('Получены данные по заказу '.CHtml::encode($retailOrderId));

        try
        {
          $orderWriter = new RetailCrmOrderManager();
          $orderWriter->setRetailCrmStatuses($statusList);
          $orderWriter->setOrderData(Arr::reset($orders));
        }
        catch(Exception $e)
        {
          $retailCrmApi->getLogger()->error($e->getMessage());
        }
      }
    }
  }
}