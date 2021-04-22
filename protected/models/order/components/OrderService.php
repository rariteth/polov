<?php

use argilla\collection\components\CollectionManager;
use argilla\order\interfaces\PickpointManagerInterface;

class OrderService
{
  public $lastStepRoute = 'order/thirdStep';

  /** @var bool выводить кнопку оплаты на 3-м шаге */
  public $paymentUrlOnThirdStep = false;

  /**
   * argilla\deliveryCalculator\interfaces\IOrderDeliveryCalculator
   */
  private $orderDeliveryCalculator;

  /** @var CollectionManager */
  private $basket;

  private $paymentUrl;

  /** @var PickpointManagerInterface */
  private $pikcpointManager;

  /** @var \argilla\core\arr\ArrayFilterInterface|null */
  private $paymentMethodFilter;

  /** @var \argilla\core\logger\ILogger */
  private $logger;

  public function __construct(CollectionManager $basket)
  {
    $this->basket = $basket;
    $this->orderDeliveryCalculator = new \argilla\deliveryCalculator\domains\OrderDeliveryCalculator(); // new MixDeliveryCalculator($this->deliveryService);
    $this->logger = new \argilla\core\logger\DummyLogger();
  }

  public function setLogger(\argilla\core\logger\ILogger $logger)
  {
    $this->logger = $logger;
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

  public function setPickpointManager(PickpointManagerInterface $pickpointManager)
  {
    $this->pikcpointManager = $pickpointManager;
  }

  public function fillAndValidateForm(FOrderForm $form)
  {
    return Yii::app()->request->getParam(CHtml::modelName($form->model)) && $form->process();
  }

  /**
   * @param FOrderForm $orderForm
   * @param CollectionManager $basket
   * @param array $vars
   *
   * @return \argilla\order\entity\Order|null
   */
  public function createOrder(FOrderForm $orderForm, CollectionManager $basket)
  {
    $orderFactory = new argilla\order\factory\BasketOrderFactory();
    $order = $orderFactory->create(
      $orderForm->model,
      $orderForm->getDeliveryForm()->model,
      $orderForm->getPaymentForm()->model,
      $basket,
      $this->orderDeliveryCalculator,
      $this->getSelectedPickpoint()
    );

    if( $order->getPayment()->getTypeId() == \argilla\order\entity\Payment::NON_CASH )
    {
      $billDetails = $orderForm->getPaymentForm()->elements['billDetails']->model;
      $order->getPayment()->setDetails($billDetails->getAttributes($billDetails->getSafeAttributeNames()));
    }

    //Записываем адрес точки самовыза
    if( $pickpointId = $order->getDelivery()->getPickpointId() )
    {
      $warehouse = \argilla\modules\remainder\models\Warehouse::model()->findByPk($pickpointId);
      $order->getDelivery()->setAddress($warehouse->address);
    }

    if( !empty(Yii::app()->user->getId()) )
    {
      $order->getBuyer()->setId(Yii::app()->user->getId());
    }

    if( $roistatCookie = Yii::app()->request->cookies['roistat_visit'] )
    {
      $order->setCustomField('roistat', $roistatCookie->value);
    }

    Yii::app()->eventManager->trigger(EventManager::ORDER_MAKE, $order, $basket);

    return $order;
  }

  public function autoCreateUser(\argilla\order\entity\Order $order)
  {
    if( empty(Yii::app()->user->getId()) )
    {
      $userManager = new UserManager();
      $userId = $userManager->getUserIdForBuyer($order->getBuyer());
      $order->getBuyer()->setId($userId);
    }
  }

  /**
   * @param \argilla\order\entity\Order $order
   *
   * @return \argilla\order\entity\Order|\argilla\order\entity\Order
   * @throws CDbException
   */
  public function saveOrder(argilla\order\entity\Order $order)
  {
    $repository = new argilla\order\repository\OrderRepository();
    $repository->createOrder($order);

    $order = $repository->getOrderById($order->getId());

    Yii::app()->eventManager->trigger(EventManager::ORDER_CREATED, $order);

    // Есил будет update заказа до конца рендера, то эти данные будут не актуальные, это нужно отследить и обновить данные
    Yii::app()->eventManager->triggerEndRequest(EventManager::ORDER_CREATED_ENDED_RENDER, $order);

    Yii::app()->notification->send('OrderBackend', ['order' => $order, 'number' => $order->id], null, 'backend');
    Yii::app()->notification->send('Order', ['order' => $order, 'number' => $order->id], $order->getBuyer()->getEmail());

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
    if( !$this->pikcpointManager )
      return [];

    //return [$this->pikcpointManager->getSelectedWarehouse()];
    //return $this->pikcpointManager->getPickpointList();

    return \argilla\modules\remainder\models\Warehouse::model()->isPickpoint()->findAll();
  }

  public function getSelectedPickpoint()
  {
    if( !$this->pikcpointManager )
      return null;

    return $this->pikcpointManager->getSelectedWarehouse();
  }

  public function configureForm(FOrderForm $form)
  {
    if( $this->pikcpointManager )
      $this->pikcpointManager->fillForm($form);

    $this->filterPaymentMethods($form);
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
    $this->configureForm($form);
    $isSubmitAndValid = $this->fillAndValidateForm($form);

    $order = $this->createOrder($form, $this->basket);
    if( $isSubmitAndValid )
    {
      $order = $this->saveOrder($order);
      if( !env('APP_DISABLE_CLEAR_ORDER', false) )
        $this->basket->clear();

      Yii::app()->session['orderSuccess'] = true;
      Yii::app()->session['orderId'] = $order->getId();

      try
      {
        $this->paymentUrl = $this->createPaymentUrl($form, $order);
      }
      catch(Throwable $exception)
      {
        $this->logger->error($exception->getMessage().' orderId = '.$order->getId());
      }

      if( $this->paymentUrlOnThirdStep && $this->paymentUrl )
        Yii::app()->session['paymentUrl'] = $this->paymentUrl;

      $this->response($order);
    }

    return $order;
  }

  protected function response(\argilla\order\entity\Order $order)
  {
    $redirectUrl = !$this->paymentUrlOnThirdStep && $this->paymentUrl ? $this->paymentUrl : Yii::app()->createAbsoluteUrl($this->lastStepRoute);

    $responseData = new ResponseData();
    $responseData->setRedirect($redirectUrl);
    $responseData->addEvent('purchase', $order);
    Yii::app()->response->json($responseData);
  }

  /**
   * refs #60043
   */
  protected function filterPaymentMethods(FOrderForm $form)
  {
    if( !($selectedPickpoint = $this->getSelectedPickpoint()) )
      return;

    $skipPaymentTypeId = [];

    if( $merchant = $selectedPickpoint->getMerchant() )
    {
      $allowedPaymentSystemIdList = array_unique(array_map(function (\argilla\modules\paymentSystem\abstracts\PaymentSystemInterface $paymentSystem) {
        return $paymentSystem->getTypeId();
      }, $merchant->getPaymentSystemsList()));

      $dao = new DaoOrder();
      $criteria = new CDbCriteria();
      $criteria->compare('payment_system_type_id', '<>0');
      $criteria->addNotInCondition('payment_system_type_id', $allowedPaymentSystemIdList);
      $criteria->select = 'id';
      $skipPaymentTypeId = array_keys($dao->getOrderPaymentTypes($criteria, false, 'id'));
    }

    $this->paymentMethodFilter = new argilla\core\arr\ArrayFilterThroughCallback(function (array &$array) use($skipPaymentTypeId) {
      $array = array_filter($array, function ($key) use($skipPaymentTypeId) {
        return !in_array($key, $skipPaymentTypeId);
      }, ARRAY_FILTER_USE_KEY);
    });

    if( $this->paymentMethodFilter )
    {
      if( isset($form->getPaymentForm()->elements['payment_type_id']->items) )
        $this->paymentMethodFilter->filter($form->getPaymentForm()->elements['payment_type_id']->items);
    }
  }

  private function createPaymentUrl(FOrderForm $form, \argilla\order\entity\Order $order): ?string
  {
    if( !$paymentService = $order->getPayment()->getPaymentRequest() )
      return null;

    if( !($paymentUrl = $paymentService->createPaymentUrl()) )
      return null;

    return $paymentUrl;
  }
}