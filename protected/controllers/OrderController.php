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
    $this->breadcrumbs = array('Список позиций');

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

    $this->renderBasketFirstStep();
  }

  public function actionSecondStep()
  {
    if( $this->basket->isEmpty() )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    $this->breadcrumbs = array('Ваши контакты');

    $orderForm = $this->processSubmitForm();

    $deliveryService = new argilla\ext\onTime\DeliveryService();
    $deliveryInformation = $deliveryService->getDeliveryInformation(Yii::app()->location->getCurrentLocation()->getId(), GitinvestHelper::createParcelList($this->basket->getCollection()));

    $this->render('second_step', array(
      'form' => $orderForm,
      'model' => $orderForm->model,
      'deliveryInformation' => $deliveryInformation,
      'deliveryJsonData' => $this->getDeliveryJsonData(),
    ));
  }

  public function actionThirdStep()
  {
    //if( $this->basket->isEmpty() && !Yii::app()->session->get('orderSuccess', false) )
//      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    if( !($orderId = Yii::app()->session['orderId']) )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    $orderRepository = new argilla\order\repository\OrderRepository();
    $order = $orderRepository->getOrderById($orderId);

    //Yii::app()->session->remove('orderId');
    //Yii::app()->session->remove('orderSuccess');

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

      Yii::app()->session['orderSuccess'] = true;
      Yii::app()->session['orderId'] = $order->getId();

      $responseData = new ResponseData();
      $responseData->setRedirect($this->getSuccessUrl($order));
      $responseData->addEvent('purchase', $order);
      Yii::app()->response->json($responseData);
    }

    return $orderForm;
  }

  private function getDeliveryJsonData()
  {
    $orderFactory = new \argilla\order\factory\BasketOrderFactory();
    $order = $orderFactory->create(null, null, null, $this->basket);
    $deliveryCalculator = new \argilla\deliveryCalculator\domains\OrderDeliveryCalculator();

    $deliveryService = new argilla\ext\onTime\DeliveryService();

    $parcelList = GitinvestHelper::createParcelList($this->basket->getCollection());
    $currentDeliveryInformation = $deliveryService->getDeliveryInformation(Yii::app()->location->getCurrentLocation()->getId(), $parcelList);
    $moscowDeliveryInformation = $deliveryService->getDeliveryInformation(Yii::app()->location->defaultLocationId, $parcelList);

    if( $moscowDeliveryInformation->isValid() )
    {
      $moscow = $deliveryCalculator->getDeliveryById(OrderDeliveryType::DELIVERY_MOSCOW);
      $moscow->setDeliveryPrice($moscowDeliveryInformation->getDeliveryPrice());
      $moscow->setDeliveryInfo(GitinvestHelper::renderDeliveryInfo($moscowDeliveryInformation));
    }

    if( $currentDeliveryInformation->isValid() )
    {
      $moscowRegion = $deliveryCalculator->getDeliveryById(OrderDeliveryType::DELIVERY_MOSCOW_REGION);
      $moscowRegion->setDeliveryPrice($currentDeliveryInformation->getDeliveryPrice());
      $moscowRegion->setDeliveryInfo(GitinvestHelper::renderDeliveryInfo($currentDeliveryInformation));

      $region = $deliveryCalculator->getDeliveryById(OrderDeliveryType::DELIVERY_REGION);
      $region->setDeliveryPrice($currentDeliveryInformation->getDeliveryPrice());
      $region->setDeliveryInfo(GitinvestHelper::renderDeliveryInfo($currentDeliveryInformation));
    }

    return json_encode($deliveryCalculator->getCalculatedDeliveryList($order));
  }

  private function fixDelivery(\argilla\order\domains\Delivery $delivery)
  {
    if( empty($delivery->getTypeId()) || $delivery->getTypeId() == OrderDeliveryType::SELF_DELIVERY )
      return;

    $deliveryService = new argilla\ext\onTime\DeliveryService();
    $parcelList = GitinvestHelper::createParcelList($this->basket->getCollection());

    if( in_array($delivery->getTypeId(), [OrderDeliveryType::DELIVERY_REGION, OrderDeliveryType::DELIVERY_MOSCOW_REGION]) )
    {
      $deliveryInformation = $deliveryService->getDeliveryInformation(Yii::app()->location->getCurrentLocation()->getId(), $parcelList);
    }
    else if( $delivery->getTypeId() == OrderDeliveryType::DELIVERY_MOSCOW )
    {
      $deliveryInformation = $deliveryService->getDeliveryInformation(Yii::app()->location->defaultLocationId, $parcelList);
    }

    if( $deliveryInformation->isValid() )
    {
      $delivery->setSum($deliveryInformation->getDeliveryPrice());
    }
  }

  private function createOrder(FOrderForm $orderForm)
  {
    $orderFactory = new argilla\order\factory\BasketOrderFactory();

    $order = $orderFactory->create($orderForm->model, $orderForm->getDeliveryForm()->model, $orderForm->getPaymentForm()->model, $this->basket);
    //$rep = new argilla\order\repository\OrderRepository();
    //$order = $rep->getOrderById(49);

    if( !empty(Yii::app()->user->getId()) )
    {
      $order->getBuyer()->setId(Yii::app()->user->getId());
    }
    else
    {
      $userManager = new UserManager();
      $userId = $userManager->getUserIdForBuyer($order->getBuyer());
      $order->getBuyer()->setId($userId);
    }

    if( Yii::app()->user->isCallcenterOperator() )
      $order->setOperatorId(Yii::app()->user->getId());

    if( $roistatCookie = Yii::app()->request->cookies['roistat_visit'] )
    {
      $order->setCustomField('roistat', $roistatCookie->value);
    }

    $this->fixDelivery($order->getDelivery());

    $repository = new \argilla\order\repository\OrderRepository();
    $repository->createOrder($order);

    $order = $repository->getOrderById($order->getId());

    Yii::app()->eventManager->trigger(EventManager::ORDER_AFTER_CREATE, $order);
    Yii::app()->eventManager->triggerEndRequest(EventManager::ORDER_AFTER_RENDER, $order);

    Yii::app()->notification->send('OrderBackend', ['order' => $order], null, 'backend');
    Yii::app()->notification->send('Order', ['order' => $order], $order->getBuyer()->getEmail());

    $this->basket->clear();

    return $order;
  }

  private function getSuccessUrl(\argilla\order\domains\Order $order)
  {
    if( !empty($order->getPayment()) && $order->getPayment()->isEPay() )
    {
      $sbrfService = new \argilla\ext\sbrf\SBRFService();
      return $sbrfService->getPaymentUrl($order);

      //return (new AssistSystem($order->getId()))->renderWidget(true);
    }

    return $this->createAbsoluteUrl('order/thirdStep');
  }
}