<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
class OrderController extends FController
{
  const CLASS_WRAPPER = 'js-wrapper-basket';

  public function filter()
  {
    return array('ajaxOnly + ajax, completeCode');
  }

  public function actionCompleteCode()
  {
    $request = Yii::app()->request;
    $data = $request->getPost($this->basket->keyCollection);
    $promoCode = Arr::cut($data, 'promoCode');

    $errorMessage = null;
    $discount = 0;

    if( $promoCode )
    {
      $promo = PromoCode::model()->findByAttributes(array('code' => $promoCode));

      if( !$promo )
      {
        $errorMessage = 'ПРОМО-КОД НЕ ВЕРНЫЙ';
        Yii::app()->session->remove(PromoCodeWidget::PROMO_KEY);
      }
      else
        $this->basket->completePromoCode($promo);
    }
    else
    {
      $errorMessage = 'ПРОМО-КОД НЕ УКАЗАН';
    }

    $this->forward('basket/ajax', false);
    $this->renderBasketFirstStep(array('errorMessage' => $errorMessage));
  }

  public function actionFirstStep()
  {
    $this->breadcrumbs = array('Корзина');

    if( Yii::app()->request->isAjaxRequest )
    {
      $this->processSubmitForm();
      $this->forward('basket/ajax', false);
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
      'platronPaymentTypes' => PlatronPaymentType::model()->findAll() //OrderPaymentType::model()->findAll()
    ));
  }

  public function actionThirdStep()
  {
    if( $this->basket->isEmpty() && !Yii::app()->session->get('orderSuccess', false) )
      Yii::app()->request->redirect($this->createUrl('order/firstStep'));

    $orderId = Yii::app()->session['orderId'];
    Yii::app()->session->remove('orderId');
    Yii::app()->session->remove('orderSuccess');

    $this->breadcrumbs = array('Корзина');
    $this->render('third_step', array('orderId' => $orderId));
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
      $orderForm->sendNotificationBackend();
      $orderForm->sendNotification($orderForm->model->email);

      $this->basket->clear();

      echo CJSON::encode(array(
        'status' => 'ok',
        'redirect'  => $orderForm->getSuccessUrl(),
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