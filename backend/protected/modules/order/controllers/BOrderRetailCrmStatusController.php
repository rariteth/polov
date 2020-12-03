<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\ext\retailCrm\components\api\RetailCrmApi;

class BOrderRetailCrmStatusController extends BController
{
  public $position = 90;

  public $name = 'Статусы RetailCrm';

  public function actionIndex()
  {
    $retailCrmApi = new RetailCrmApi();
    $statusList = $retailCrmApi->getStatusGroupList();

    $dao = $this->getDaoRetailStatus();
    $compliance = Arr::indexBy($dao->getAll(), 'code');

    foreach($statusList as $key => $item)
    {
      $statusList[$key]['primaryKey'] = $key;
      $statusList[$key]['order_status_id'] = Arr::get($compliance, $item['code']);
    }

    $this->render('index', [
      'dataProvider' => new CArrayDataProvider(array_values($statusList), [
        'keyField' => 'code',
        'pagination' => [
          'pageSize' => 1000,
        ],
      ])
    ]);
  }

  public function actionOnflyedit()
  {
    $field = Yii::app()->request->getPost('field');
    $value = Yii::app()->request->getPost('value');
    $code = Yii::app()->request->getPost('id');

    $dao = $this->getDaoRetailStatus();

    if( empty($value)  )
      $dao->delete(['code' => $code]);
    else
      $dao->insertOrUpdate(['code' => $code], [$field => $value]);

    echo $value;
    Yii::app()->end();
  }

  public function actionSendToRetail($id)
  {
    $orderRepository = new \argilla\order\repository\OrderRepository();
    if( !($order = $orderRepository->getOrderById($id)) )
      throw new Http404Exception();

    \argilla\ext\retailCrm\components\RetailCrmHelper::getInstance()->sendOrderToRetail($order);

    if( !headers_sent() )
      $this->redirect(Yii::app()->request->urlReferrer);
  }

  private function getDaoRetailStatus()
  {
    return new DaoCommon('{{retailcrm_status}}');
  }
}