<?php

namespace argilla\modules\poscredit\controllers;

use argilla\core\sign\Sign;
use argilla\modules\poscredit\PosCredit;
use argilla\order\repository\OrderRepository;
use Yii;

class PoscreditController extends \FController
{
  public function actionPayment()
  {
    $this->alternativeViewPath = Yii::app()->viewPath;

    $orderId = Yii::app()->request->getParam('order');
    if( !Sign::getInstance()->validateSign($orderId, Yii::app()->request->getParam('sign')) )
      throw new \Http404Exception();

    $repository = new OrderRepository();
    $order = $repository->getOrderById($orderId);

    $posCredit = new PosCredit();
    $posCredit->pay($order);

    $this->render('frontend.modules.poscredit.views.payment', [
      'orderId' => $orderId,
      'order' => $order
    ]);
  }
}