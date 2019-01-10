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
  const CLASS_WRAPPER = 'ajax-basket-list';

  /**
   * @var OrderService
   */
  private $orderService;

  public function init()
  {
    parent::init();
    $this->orderService = new OrderService($this->basket);
  }

  /**
   * Действие объединяет 1-й и 2-й шаг корзины
   * для актвации в routes.php нужно перед orderFirstStep длобавить строку, вот так (orderFirstStep не коментировать):
   * 'orderOrder' => array('order/order', 'pattern' => 'order_first_step'),
   * 'orderFirstStep' => array('order/firstStep', 'pattern' => 'order_first_step'),
   *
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
    $this->basket->ui->ajaxUpdate(self::CLASS_WRAPPER);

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
    $this->basket->ui->ajaxUpdate(self::CLASS_WRAPPER);

    $data = [];
    $view = $this->basket->isEmpty() ? 'empty' : 'first_step';
    if( Yii::app()->request->isAjaxRequest )
      $this->renderPartial($view, $data);
    else
      $this->render($view, $data);
  }

  /**
   * @throws CDbException
   * @throws CException
   */
  public function actionSecondStep()
  {
    if( $this->basket->isEmpty() )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    $form = $this->orderService->createForm();
    $this->orderService->listenOrderForm($form);

    $this->breadcrumbs = ['Ваши контакты'];

    $data = [
      'form' => $form,
      'deliveryJsonData' => json_encode($this->orderService->getDeliveryList($form)),
      //'pickPointList' => json_encode($this->orderService->getPickPointList()),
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

    Yii::app()->session->remove('orderId');
    Yii::app()->session->remove('orderSuccess');

    $this->breadcrumbs = ['Заказ оформлен'];

    $this->render('third_step', array(
      'orderId' => $orderId,
      'order' => $order,
      'username' => $order->getBuyer()->getName()
    ));
  }
}