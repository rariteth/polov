<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */

Yii::import('frontend.extensions.promoCode.PromoCodeWidget');
Yii::import('backend.modules.order.models.Merchant');

class OrderController extends FController
{
  public $layout = 'lite';

  const AJAX_BLOCK_ID = 'ajax-basket-list';

  /**
   * @var OrderService
   */
  private $orderService;

  /**
   * @throws CException
   * @throws ErrorException
   */
  public function init()
  {
    parent::init();

    $logger = new \argilla\core\logger\Logger('order_errors.log');
    $this->orderService = new OrderService($this->basket);
    $this->orderService->paymentUrlOnThirdStep = true;
    $this->orderService->setLogger($logger);
  }
  
  public function behaviors()
  {
    return CMap::mergeArray(parent::behaviors(), array(
      'orderBehavior' => array('class' => 'OrderBehavior'),
    ));
  }
  
  /**
   * Действие объединяет 1-й и 2-й шаг корзины
   * для актвации в routes.php нужно перед orderFirstStep длобавить строку, вот так (orderFirstStep не коментировать):
   * 'orderOrder' => array('order/order', 'pattern' => 'order_first_step'),
   * 'orderFirstStep' => array('order/firstStep', 'pattern' => 'order_first_step'),
   * @throws CException
   */
  public function actionOrder()
  {
    $this->breadcrumbs = ['Ваша корзина'];

    $this->orderService->listenBasket();
    $form = $this->orderService->createForm();
    $this->orderService->listenOrderForm($form);

    $data = [
      'form' => $form,
      'deliveryJsonData' => json_encode($this->orderService->getDeliveryList($form)),
    ];

    $this->basket->ui->ajaxUrl = Yii::app()->createUrl('order/firstStep');
    $this->basket->ui->ajaxUpdate(self::AJAX_BLOCK_ID);

    $view = $this->basket->isEmpty() ? 'empty' : 'first_and_second';

    if( Yii::app()->request->isAjaxRequest )
      $this->renderPartial($view, $data);
    else
      $this->render($view, $data);
  }

  /**
   * @throws CException
   */
  public function actionFirstStep()
  {
    $this->breadcrumbs = ['Список позиций'];

    $this->orderService->listenBasket();

    $this->basket->ui->ajaxUrl = Yii::app()->createUrl('order/firstStep');
    $this->basket->ui->ajaxUpdate(self::AJAX_BLOCK_ID);

    $data = [];
    $view = $this->basket->isEmpty() ? 'empty' : 'first_step';
    if( Yii::app()->request->isAjaxRequest )
      $this->renderPartial($view, $data);
    else
      $this->render($view, $data);
  }

  /**
   * @throws CException
   * @throws ErrorException
   */
  public function actionSecondStep()
  {
    if( $this->basket->isEmpty() )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    $form = $this->orderService->createForm();

    $pickpointManager = new \argilla\modules\remainder\components\PickpointManager();
    $this->orderService->setPickpointManager($pickpointManager);

    $form->getDeliveryForm()->model->delivery_type_id = \argilla\order\entity\Delivery::TYPE_SELF;
    $order = $this->orderService->listenOrderForm($form);

    $this->breadcrumbs = ['Ваши контакты'];

    $data = [
      'form' => $form,
      'order' => $order,
      'deliveryJsonData' => json_encode($this->orderService->getDeliveryList($form)),
      'selectedPickpoint' => $this->orderService->getSelectedPickpoint(),
      'pickPointList' => $this->orderService->getPickPointList(),
      'needWaitDelivery' => $pickpointManager->isNeedWaitDelivery(),
    ];

    $this->render('second_step', $data);
  }

  /**
   * @throws CException
   */
  public function actionThirdStep()
  {
    if( $this->basket->isEmpty() && !Yii::app()->session->get('orderSuccess', false) )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    if( !($orderId = Yii::app()->session['orderId']) )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    $orderRepository = new argilla\order\repository\OrderRepository();
    $order = $orderRepository->getOrderById($orderId);

    $paymentUrl = Yii::app()->session->get('paymentUrl');
    Yii::app()->session->remove('orderId');
    Yii::app()->session->remove('orderSuccess');
    Yii::app()->session->remove('paymentUrl');

    $this->breadcrumbs = ['Заказ оформлен'];
    
    $this->createXlsFor1C($orderId);

    $this->render('third_step', array(
      'orderId' => $orderId,
      'order' => $order,
      'username' => $order->getBuyer()->getName(),
      'paymentUrl' => $paymentUrl
    ));
  }
  
  public function actionPaymentSuccess()
  {
    $this->breadcrumbs = ['Заказ оплачен'];
    
    $this->render('payment_success', array());
  }
}
