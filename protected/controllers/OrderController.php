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

  /**
   * @var OrderService
   */
  private $orderService;

  public function init()
  {
    parent::init();
    $this->orderService = new OrderService();
  }

  public function actionFirstStep()
  {
    $this->breadcrumbs = array('Список позиций');

    if( Yii::app()->request->isAjaxRequest )
    {
      //$this->processSubmitForm();
      $this->forward('basket/ajax', false);
      $this->basket->collection->refresh();
    }
    else
    {
      $this->basket->ui->ajaxUrl = Yii::app()->createUrl('order/firstStep');
      $this->basket->ui->ajaxUpdate(self::CLASS_WRAPPER);
    }

    $this->renderBasketFirstStep();
  }

  public function actionSecondStep()
  {
    if( $this->basket->isEmpty() )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    $form = $this->orderService->createForm();
    $isSubmitAndValid = $this->orderService->fillAndValidateForm($form);
    $order = $this->orderService->createOrder($form, $this->basket);
    //$this->orderService->autoCreateUser($order);
    //$this->orderService->configureForm($form, $order);

    if( $isSubmitAndValid )
    {
      $this->orderService->saveOrder($order);
      $this->basket->clear();

      Yii::app()->session['orderSuccess'] = true;
      Yii::app()->session['orderId'] = $order->getId();

      $responseData = new ResponseData();
      $responseData->setRedirect($this->getSuccessUrl($order));
      $responseData->addEvent('purchase', $order);
      Yii::app()->response->json($responseData);
    }
    else
    {
      $this->breadcrumbs = array('Ваши контакты');

      $this->render('second_step', array(
        'form' => $form,
        'model' => $form->model,
        'deliveryJsonData' => json_encode($this->orderService->getDeliveryList($order)),
        //'pickPointList' => json_encode($this->orderService->getPickPointList()),
      ));
    }
  }

  public function actionThirdStep()
  {
    if( $this->basket->isEmpty() && !Yii::app()->session->get('orderSuccess', false) )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    if( !($orderId = Yii::app()->session['orderId']) )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    $orderRepository = new argilla\order\repository\OrderRepository();
    $order = $orderRepository->getOrderById($orderId);

    Yii::app()->session->remove('orderId');
    Yii::app()->session->remove('orderSuccess');

    $this->breadcrumbs = array('Заявка оформлена');

    $this->render('third_step', array(
      'orderId' => $orderId,
      'order' => $order,
      'username' => $order->getBuyer()->getName()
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

  private function getSuccessUrl(\argilla\order\domains\Order $order)
  {
    /*
    if( !empty($order->getPayment()) && $order->getPayment()->isEPay() )
    {
      $sbrfService = new \argilla\ext\sbrf\SBRFService();
      return $sbrfService->getPaymentUrl($order);

      //return (new AssistSystem($order->getId()))->renderWidget(true);
    }
    */

    return $this->createAbsoluteUrl('order/thirdStep');
  }
}