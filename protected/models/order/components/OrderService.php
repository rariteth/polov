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
  /**
   * argilla\deliveryCalculator\interfaces\IOrderDeliveryCalculator
   */
  private $orderDeliveryCalculator;

  private $deliveryService;

  private $pickPointList;

  public function __construct()
  {
    $this->deliveryService = new \argilla\ext\onTime\DeliveryService();
    $this->orderDeliveryCalculator = new MixDeliveryCalculator($this->deliveryService);
  }

  /**
   * @return FOrderForm
   */
  public function createForm()
  {
    $orderForm = new FOrderForm('OrderForm', new Order());
    $orderForm->scrollToInvalidField = true;
    $orderForm->ajaxValidation();

    if( Yii::app()->user->isCallcenterOperator() )
    {
      $orderForm->loadFromSession = false;
      $orderForm->autocomplete = false;
    }

    return $orderForm;
  }

  public function fillAndValidateForm(FOrderForm $form)
  {
    return Yii::app()->request->getParam('Order') && $form->process();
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

    return $order;
  }

  public function saveOrder(argilla\order\interfaces\IOrder $order)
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

  public function getDeliveryList(\argilla\order\interfaces\IOrder $order)
  {
    return $this->orderDeliveryCalculator->getCalculatedDeliveryList($order);
  }

  /**
   * @return array
   */
  public function getPickPointList()
  {
    if( is_null($this->pickPointList) )
    {
      $this->pickPointList = $this->deliveryService->getPickPointList(Yii::app()->location->getCurrentLocation()->getId());
    }

    return $this->pickPointList;
  }

  public function configureForm(FOrderForm $form, argilla\order\interfaces\IOrder $order)
  {
    $this->fillPickPointList($form);
    $this->configureDeliveryForSwings($form, $order);
  }

  private function fillPickPointList(FOrderForm $form)
  {
    $pickPointList = CHtml::listData($this->getPickPointList(), 'code', function ($item) {
      return $item['address'];
    });

    asort($pickPointList);

    $form->getDeliveryForm()->elements['pickpoint_id']->items = $pickPointList;
  }

  private function configureDeliveryForSwings(FOrderForm $form, argilla\order\interfaces\IOrder $order)
  {
    if( $this->deliveryService->isA107(Yii::app()->location->getCurrentLocation()->getId()) )
    {
      if( !GitinvestHelper::isHaveSwings() )
        return;

      if( $form->getDeliveryForm()->model->delivery_type_id == OrderDeliveryType::DELIVERY_TO_PICK_POINT )
        $form->getDeliveryForm()->model->delivery_type_id = null;

      unset($form->getDeliveryForm()->elements['delivery_type_id']->items[OrderDeliveryType::DELIVERY_TO_PICK_POINT]);
    }
  }
}