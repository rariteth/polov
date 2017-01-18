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
      $this->basket->collection->refresh();
    }
    else
    {
      $this->basket->ui->ajaxUrl = Yii::app()->createUrl('order/firstStep');
      $this->basket->ui->ajaxUpdate(self::CLASS_WRAPPER);
    }

    $secondStepContent = !$this->basket->isEmpty() ? $this->getSecondStepContent() : '';

    $data = [
      'deliveryJsonData' => $this->getDeliveryJsonData(),
    ];

    $this->renderBasketFirstStep($data, $secondStepContent);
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
    ));
  }

  public function actionThirdStep()
  {
    if( $this->basket->isEmpty() && !Yii::app()->session->get('orderSuccess', false) )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    if( !($orderId = Yii::app()->session['orderId']) )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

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
    $orderForm->scrollToInvalidField = true;
    $orderForm->ajaxValidation();

    if( Yii::app()->user->isCallcenterOperator() )
    {
      $orderForm->loadFromSession = false;
      $orderForm->autocomplete = false;
    }

    if( Yii::app()->request->getParam('Order') && $orderForm->process() )
    {
      $order = $this->createOrder($orderForm);

      echo CJSON::encode(array(
        'status' => 'ok',
        'callbacks' => [
          'eventOrderSuccess' => [
            'order' => [
              'id' => $order->getId(),
              'totalSum' => $order->getTotalSum(),
              'items' => array_reduce($order->getProducts(), function($items, $item) {
                /** @var \argilla\order\domains\Product $item */
                $items[] = [
                  'id' => $item->getId(),
                  'name' => $item->getName(),
                  'price' => $item->getPrice(),
                  'quantity' => $item->getCount(),
                ];
                return $items;
              }, []),
            ]
          ],
        ],
        'redirect' => $this->getSuccessUrl($order),
      ));

      Yii::app()->session['orderSuccess'] = true;
      Yii::app()->session['orderId'] = $order->getId();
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

  private function getDeliveryJsonData()
  {
    $orderFactory = new \argilla\order\factory\BasketOrderFactory();
    $order = $orderFactory->create(null, null, null, $this->basket);
    $deliveryCalculator = new \argilla\deliveryCalculator\domains\OrderDeliveryCalculator();

    return json_encode($deliveryCalculator->getCalculatedDeliveryList($order));
  }

  private function createOrder(FOrderForm $orderForm)
  {
    $orderFactory = new \argilla\order\factory\BasketOrderFactory();
    $order = $orderFactory->create($orderForm->model, $orderForm->getDeliveryForm()->model, $orderForm->getPaymentForm()->model, $this->basket);

    if(!empty(Yii::app()->user->getId()))
      $order->getBuyer()->setId(Yii::app()->user->getId());

    if(Yii::app()->user->isCallcenterOperator())
      $order->setOperatorId(Yii::app()->user->getId());

    $this->changeExternalOrderType($order);

    $repository = new \argilla\order\repository\OrderRepository();
    $repository->createOrder($order);

    $order = $repository->getOrderById($order->getId());
    Yii::app()->eventManager->trigger(EventManager::ORDER_AFTER_CREATE, $order);

    Yii::app()->notification->send('OrderBackend', ['order' => $order], null, 'backend');
    $orderGift = new OrderGift($order);
    Yii::app()->notification->send('Order', ['order' => $order, 'orderGift' => $orderGift], $order->getBuyer()->getEmail());

    $this->basket->clear();

    return $order;
  }

  private function getSuccessUrl(\argilla\order\domains\Order $order)
  {
    if(!empty($order->getPayment()) && $order->getPayment()->isEPay())
    {
      return (new AssistSystem($order->getId()))->renderWidget(true);
    }

    return $this->createAbsoluteUrl('order/thirdStep');
  }

  private function changeExternalOrderType(\argilla\order\domains\Order $order)
  {
    if($admitadCookie = Yii::app()->request->cookies['admitad_uid'])
    {
      $order->setExternal('admitad', $admitadCookie->value);
    }

    if($actionpayCookie = Yii::app()->request->cookies['actionpay'])
    {
      $order->setExternal('actionpay', $actionpayCookie->value);
    }

    if($advertiseCookie = Yii::app()->request->cookies['advertiseUid'])
    {
      $order->setExternal('advertise', $advertiseCookie->value);
    }
  }
}