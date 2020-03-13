<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
class PaymentController extends FController
{
  public function filters()
  {
    return array(
      'postOnly + check, result, capture',
    );
  }

  /**
   * @throws CException
   * @throws Http404Exception
   */
  public function actionSuccess()
  {
    $this->breadcrumbs = ['Оплата успешно произведена'];

    if( !($orderId = Yii::app()->request->getParam('orderId')) )
     throw new Http404Exception();

    $repository = new \argilla\order\repository\OrderRepository();
    if( !($order = $repository->getOrderById($orderId)) )
      throw new Http404Exception();

    $this->render('success', array(
      'order' => $order,
    ));
  }

  /**
   * @throws CException
   * @throws Http404Exception
   */
  public function actionFailure()
  {
    $this->breadcrumbs = ['Оплата не произведена'];

    if( !($orderId = Yii::app()->request->getParam('orderId')) )
      throw new Http404Exception();

    $repository = new \argilla\order\repository\OrderRepository();
    if( !($order = $repository->getOrderById($orderId)) )
      throw new Http404Exception();

    $this->render('failure', array(
      'order' => $order,
      'textBlock' => $this->textBlockRegister('Оплата не произведена', 'Оплата не произведена.', array('class' => 'success-message bb center red')),
    ));
  }

  protected function beforeAction($action)
  {
    Utils::yiiLogDisabled();

    return parent::beforeAction($action);
  }
}