<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\collection\components\CollectionManager;

class OrderService
{
  public $lastStepRoute = 'order/thirdStep';

  /**
   * argilla\deliveryCalculator\interfaces\IOrderDeliveryCalculator
   */
  private $orderDeliveryCalculator;

  private $pickPointList;

  /** @var CollectionManager */
  private $basket;

  private $paymentUrl;

  public function __construct(CollectionManager $basket)
  {
    $this->basket = $basket;
    $this->orderDeliveryCalculator = new \argilla\deliveryCalculator\domains\OrderDeliveryCalculator(); // new MixDeliveryCalculator($this->deliveryService);
  }

  /**
   * @return FOrderForm
   */
  public function createForm()
  {
    $orderForm = new FOrderForm('OrderForm', new Order());
    $orderForm->scrollToInvalidField = true;
    $orderForm->ajaxValidation();

    return $orderForm;
  }

  public function setPaymentUrl($paymentUrl)
  {
    $this->paymentUrl = $paymentUrl;
  }

  public function fillAndValidateForm(FOrderForm $form)
  {
    return Yii::app()->request->getParam(CHtml::modelName($form->model)) && $form->process();
  }

  /**
   * @param FOrderForm $orderForm
   * @param CollectionManager $basket
   *
   * @return \argilla\order\domains\Order|null
   */
  public function createOrder(FOrderForm $orderForm, CollectionManager $basket)
  {
    $orderFactory = new argilla\order\factory\BasketOrderFactory();
    $order = $orderFactory->create($orderForm->model, $orderForm->getDeliveryForm()->model, $orderForm->getPaymentForm()->model, $basket, $this->orderDeliveryCalculator);

    if( !empty(Yii::app()->user->getId()) )
    {
      $order->getBuyer()->setId(Yii::app()->user->getId());
    }

    if( $roistatCookie = Yii::app()->request->cookies['roistat_visit'] )
    {
      $order->setCustomField('roistat', $roistatCookie->value);
    }

    return $order;
  }

  public function autoCreateUser(\argilla\order\domains\Order $order)
  {
    if( empty(Yii::app()->user->getId()) )
    {
      $userManager = new UserManager();
      $userId = $userManager->getUserIdForBuyer($order->getBuyer());
      $order->getBuyer()->setId($userId);
    }
  }

  /**
   * @param \argilla\order\domains\Order $order
   *
   * @return \argilla\order\domains\Order|\argilla\order\entity\Order
   * @throws CDbException
   */
  public function saveOrder(argilla\order\domains\Order $order)
  {
    $repository = new argilla\order\repository\OrderRepository();
    $repository->createOrder($order);

    $order = $repository->getOrderById($order->getId());

    Yii::app()->eventManager->trigger(EventManager::ORDER_AFTER_CREATE, $order);
    Yii::app()->eventManager->triggerEndRequest(EventManager::ORDER_AFTER_RENDER, $order);

    Yii::app()->notification->send('OrderBackend', ['order' => $order], null, 'backend');
    Yii::app()->notification->send('Order', ['order' => $order], $order->getBuyer()->getEmail());

    return $order;
  }

  public function getDeliveryList(FOrderForm $orderForm)
  {
    $order = $this->createOrder($orderForm, $this->basket);

    return $this->orderDeliveryCalculator->getCalculatedDeliveryList($order);
  }

  /**
   * @return array
   */
  public function getPickPointList()
  {
    return [];
  }

  public function configureForm(FOrderForm $form, argilla\order\domains\Order $order)
  {
    $this->fillPickPointList($form);
  }

  public function listenBasket()
  {
    if( !Yii::app()->request->isAjaxRequest )
      return;

    if( empty(Yii::app()->request->getParam($this->basket->keyCollection)) )
      return;

    Yii::app()->controller->forward('basket/ajax', false);
    $this->basket->collection->refresh();

    // Если улалили все товары перезагружем страницу для отображения пустой корзины
    if( $this->basket->collection->isEmpty() )
    {
      ob_clean();
      $responseData = new ResponseData();
      $responseData->setRedirect(Yii::app()->controller->getCurrentUrl());
      Yii::app()->response->json($responseData);
    }
  }

  /**
   * @param $form
   *
   * @throws CDbException
   */
  public function listenOrderForm($form)
  {
    //$this->orderService->configureForm($form, $order);

    $isSubmitAndValid = $this->fillAndValidateForm($form);
    if( $isSubmitAndValid )
    {
      $order = $this->createOrder($form, $this->basket);
      $this->saveOrder($order);
      $this->basket->clear();

      // Оплата через сбербанк
      //$sbrfService = new \argilla\ext\sbrf\SBRFService();
      //$this->setPaymentUrl($sbrfService->getPaymentUrl($order));

      Yii::app()->session['orderSuccess'] = true;
      Yii::app()->session['orderId'] = $order->getId();

      $responseData = new ResponseData();
      $redirectUrl = $this->paymentUrl ? $this->paymentUrl :  Yii::app()->controller->createAbsoluteUrl($this->lastStepRoute);
      $responseData->setRedirect($redirectUrl);
      $responseData->addEvent('purchase', $order);
      Yii::app()->response->json($responseData);
    }
  }

  private function fillPickPointList(FOrderForm $form)
  {
    $pickPointList = CHtml::listData($this->getPickPointList(), 'code', function ($item) {
      return $item['address'];
    });

    asort($pickPointList);

    $form->getDeliveryForm()->elements['pickpoint_id']->items = $pickPointList;
  }
}