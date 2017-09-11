<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\ext\retailCrm\components\RetailCrmXml;
use argilla\ext\retailCrm\components\RetailCrmOrderWriter;
use argilla\ext\retailCrm\components\api\RetailCrmApi;

/**
 * Class RetailCrmController
 */
class RetailCrmController extends FController
{
  protected function beforeAction($action)
  {
    return parent::beforeAction($action);
  }

  public function actionIcml()
  {
    Utils::yiiLogDisabled();

    $retailCrmXml = new RetailCrmXml();
    $retailCrmXml->buildXml();
    $retailCrmXml->renderXml();
  }

  public function actionRefreshOrder()
  {
    if( $id = Yii::app()->request->getParam('id') )
    {
      $retailCrmApi = new RetailCrmApi();
      $statusList = $retailCrmApi->getStatusList();

      if( $orders = $retailCrmApi->getOrders(['numbers' => [$id]]) )
      {
        $retailCrmApi->getLogger()->log('Получены данные по заказу '.CHtml::encode($id));

        try
        {
          $orderWriter = new RetailCrmOrderWriter();
          $orderWriter->setRetailCrmStatuses($statusList);
          $orderWriter->writeData(Arr::reset($orders));
        }
        catch(Exception $e)
        {
          $retailCrmApi->getLogger()->error($e->getMessage());
        }
      }
    }
  }
}