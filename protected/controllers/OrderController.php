<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */

Yii::import('frontend.extensions.promoCode.PromoCodeWidget');

class OrderController extends FController
{
  const CLASS_WRAPPER = 'js-wrapper-basket';

  public function actionFirstStep()
  {
    $this->breadcrumbs = array('Корзина');

    if( Yii::app()->request->isAjaxRequest )
    {
      $this->processSubmitForm();
      $this->forward('basket/ajax', false);
      $this->basket->refresh();
    }
    else
    {
      $this->basket->ajaxUrl = Yii::app()->createUrl('order/firstStep');
      $this->basket->ajaxUpdate(self::CLASS_WRAPPER);
    }

    $secondStepContent = !$this->basket->isEmpty() ? $this->getSecondStepContent() : '';

    $this->renderBasketFirstStep(array(), $secondStepContent);
  }

  public function actionSecondStep()
  {
    if( $this->basket->isEmpty() )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    $this->breadcrumbs = array('Корзина');

    $orderForm = $this->processSubmitForm();

    $this->renderPartial('second_step', array(
      'form' => $orderForm,
      'model' => $orderForm->model,
      'deliveryTypes' => OrderDeliveryType::model()->findAll(),
      'platronPaymentTypes' => PlatronPaymentType::model()->findAll(),
    ));
  }

  public function actionThirdStep()
  {
    if( $this->basket->isEmpty() && !Yii::app()->session->get('orderSuccess', false) )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    $orderId = Yii::app()->session['orderId'];
    $order = Order::model()->findByPk($orderId);

    Yii::app()->session->remove('orderId');
    Yii::app()->session->remove('orderSuccess');

    $this->breadcrumbs = array('Корзина');

    $this->render('third_step', array(
      'orderId' => $orderId,
      'order' => $order
    ));
  }

  private function renderBasketFirstStep($data = array(), $concatContent = '')
  {
    $view = $this->basket->isEmpty() ? 'empty' : 'first_step';
    $this->onBeforeRender(new CEvent($this, array('data' => $data, 'view' => $view)));

    $html = array(CHtml::openTag('div', array('id' => self::CLASS_WRAPPER)));
    $html[] = $this->renderPartial($view, $data, true);
    $html[] = CHtml::closeTag('div');
    $html[] = $concatContent;

    $output = implode("\n\r", $html);

    if( !Yii::app()->request->isAjaxRequest )
    {
      $this->onBeforeRenderLayout(new CEvent($this, array('content' => $output)));
      $output = $this->renderFile($this->getLayoutFile($this->layout), array('content' => $output), true);
      $output = $this->processOutput($output);
    }

    echo $output;
  }

  private function processSubmitForm()
  {
    $orderForm = new FOrderForm('OrderForm', new Order());
    $orderForm->ajaxValidation();

    if( Yii::app()->request->getParam('Order') && $orderForm->save() )
    {
      /*$repository = new \argilla\ext\order\repository\OrderRepository();
      $order = new \argilla\ext\order\domains\Order();
      $dataMapper = new \argilla\ext\order\factory\BasketOrderFactory();
      $dataMapper->setOrderData($order, $orderForm->model);
      $dataMapper->setBayer($order->getBuyer(), $orderForm->model);
      $dataMapper->setDelivery($order->getDelivery(), $orderForm->getDeliveryForm()->model);
      $dataMapper->setProducts($order, $this->basket);
      $order->setSum($this->basket->getSumTotal() + $order->getDelivery()->getSum());
      $repository->createOrder($order);*/

      $orderForm->sendNotificationBackend();
      $orderForm->sendNotification($orderForm->model->email);
      $this->basket->clear();

      //Обработка контроллера может быть прервана в событии
      //Yii::app()->eventsManager->raiseEvent(ArgillaEvents::ORDER_SUCCESS, new EventOrder($orderForm->model));

      echo CJSON::encode(array(
        'status' => 'ok',
        'redirect' => $orderForm->getSuccessUrl(),
      ));

      Yii::app()->session['orderSuccess'] = true;
      Yii::app()->session['orderId'] = $orderForm->model->id;
      Yii::app()->end();
    }

    if( !isset($orderForm->model->agreementConfirmed) )
      $orderForm->model->agreementConfirmed = 1;

    return $orderForm;
  }

  private function getSecondStepContent()
  {
    ob_start();
    $this->forward('secondStep', false);
    $content = ob_get_contents();
    ob_end_clean();

    return $content;
  }
}