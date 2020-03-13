<?php

namespace argilla\modules\sberbankPayment\controllers;

use argilla\core\debug\requestTracer\RequestTracer;
use argilla\modules\sberbankPayment\Interactor;
use Http404Exception;
use Yii, CController;

class SberbankPaymentController extends CController
{
  /** @var Interactor */
  private $interactor;

  /** @var RequestTracer */
  private $tracer;

  public function init()
  {
    parent::init();
    $this->interactor = new Interactor();
    $this->tracer = new RequestTracer('sberbank_payment.log');
  }

  public function beforeAction($action)
  {
    if( env('SBERBANK_DEBUG', false) )
      $this->tracer->trace();

    return parent::beforeAction($action);
  }

  public function actionSuccess()
  {
    if( !($paymentSystemOrderId = Yii::app()->request->getQuery('orderId')) )
      throw new Http404Exception();

    try
    {
      $url = $this->interactor->getSuccessUrl($paymentSystemOrderId);
      $this->redirect($url, false, 200);
    }
    catch(\Throwable $exception)
    {
      $this->tracer->trace();
      $this->tracer->getLogger()->error($exception->getMessage());
      throw new Http404Exception();
      //$this->redirect(\Yii::app()->createUrl('payment/failure'), false, 200);
    }
  }

  public function actionFailed()
  {
    if( !($paymentSystemOrderId = Yii::app()->request->getQuery('orderId')) )
      throw new Http404Exception();

    try
    {
      $url = $this->interactor->getFailedUrl($paymentSystemOrderId);
      $this->redirect($url, false, 200);
    }
    catch(\Throwable $exception)
    {
      $this->tracer->trace();
      $this->tracer->getLogger()->error($exception->getMessage());
    }
  }

  public function actionCallback()
  {
    if( empty(Yii::app()->request->getQuery('mdOrder')) )
      throw new Http404Exception();

    try
    {
      [$paymentSystemOrderId, $siteOrderId, $operation, $status] = [
        Yii::app()->request->getQuery('mdOrder'),
        Yii::app()->request->getQuery('orderNumber'),
        Yii::app()->request->getQuery('operation'),
        Yii::app()->request->getQuery('status'),
      ];

      $this->interactor->processPaymentsSystemCallback($paymentSystemOrderId, $siteOrderId, $operation, $status);
    }
    catch(\Throwable $exception)
    {
      $this->tracer->trace();
      $this->tracer->getLogger()->error($exception->getMessage());
    }
  }
}