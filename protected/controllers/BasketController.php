<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
class BasketController extends FController
{
  private $renderPanel = false;

  public function filter()
  {
    return array('ajaxOnly + ajax, fastOrder, favoriteToBasket, repeatOrder');
  }

  public function actionAjax()
  {
    $this->processBasketAction();
    $this->renderAjax();
  }

  public function actionFastOrder()
  {
    $form = $this->fastOrderForm;
    $form->ajaxValidation();

    $fastOrderBasket = new argilla\collection\FBasket('fastOrderBasket', array(), false);
    $fastOrderBasket->collection->add(Yii::app()->request->getPost($this->basket->keyCollection));

    if( !$fastOrderBasket->isEmpty() && $form->process() )
    {
      $orderFactory = new \argilla\order\factory\BasketOrderFactory();
      $order = $orderFactory->createFastOrder($form->model, $fastOrderBasket);
      $this->extendOrderData($order);

      $repository = new \argilla\order\repository\OrderRepository();
      $repository->createOrder($order);
      $order = $repository->getOrderById($order->getId());

      Yii::app()->eventManager->trigger(EventManager::FAST_ORDER_AFTER_CREATE, $order);
      Yii::app()->eventManager->triggerEndRequest(EventManager::FAST_ORDER_AFTER_RENDER, $order);

      Yii::app()->notification->send('FastOrderBackend', ['order' => $order], null, 'backend');
      Yii::app()->notification->send('FastOrder', ['model' => $order], $order->getBuyer()->getEmail());

      $responseData = new ResponseData();
      $responseData->hideElement($form->id);
      $responseData->showElement($this->basket->ui->getFastOrderUI()->successMessageId);
      $responseData->addEvent('purchase', $order);
      $form->responseSuccess($responseData);
    }
  }

  public function actionFavoritesOrder()
  {
    $form = $this->favoritesOrderForm;
    $form->ajaxValidation();

    $fastOrderBasket = new argilla\collection\FBasket('favoritesOrderBasket', array(), false);
    //$fastOrderBasket->collection = clone $this->favorite->collection;

    foreach ($this->favorite->collection->toArray() as $collectionElement)
    {
      if ($collectionElement['items']['check']['itemValue'])
      {
        unset($collectionElement['items']['check']);
        $fastOrderBasket->collection->add($collectionElement);
      }
    }

    if( !$fastOrderBasket->isEmpty() && $form->process() )
    {
      $orderFactory = new \argilla\order\factory\BasketOrderFactory();
      $order = $orderFactory->createFavoritesOrder($form->model, $fastOrderBasket);
      $this->extendOrderData($order);

      $repository = new \argilla\order\repository\OrderRepository();
      $repository->createOrder($order);
      $order = $repository->getOrderById($order->getId());

      Yii::app()->eventManager->trigger(EventManager::FAST_ORDER_AFTER_CREATE, $order);
      Yii::app()->eventManager->triggerEndRequest(EventManager::FAST_ORDER_AFTER_RENDER, $order);

      Yii::app()->notification->send('FavoritesOrderBackend', ['model' => $order, 'order' => $order], null, 'backend');
      Yii::app()->notification->send('FavoritesOrder', ['model' => $order], $order->getBuyer()->getEmail());

      $formMessage = $this->textBlockRegister(
        'Избранное - Заявка принята',
        '<div class="m7">Ваша заявка принята.</div><div>Наш менеджер свяжется с вами в ближайшее время.</div>',
        null
      );
      $form->responseSuccess($formMessage);
    }
  }

  public function actionRequest()
  {
    $form = $this->getRequestForm();
    $form->ajaxValidation();

    $basket = new argilla\collection\FBasket('request', [], false);
    $basket->collection->add(Yii::app()->request->getPost($this->basket->keyCollection));

    if( !$basket->isEmpty() && $form->process() )
    {
      $orderFactory = new \argilla\order\factory\BasketOrderFactory();
      $order = $orderFactory->createRequestProduct($form->model, $basket);
      $this->extendOrderData($order);

      $repository = new \argilla\order\repository\OrderRepository();
      $repository->createOrder($order);
      $order = $repository->getOrderById($order->getId());

      Yii::app()->eventManager->trigger(EventManager::REQUEST_ORDER_AFTER_RENDER, $order);
      Yii::app()->eventManager->triggerEndRequest(EventManager::REQUEST_ORDER_AFTER_RENDER, $order);

      Yii::app()->notification->send('RequestProductBackend', ['order' => $order], null, 'backend');
      Yii::app()->notification->send('RequestProductOrder', ['model' => $order], $order->getBuyer()->getEmail());

      $responseData = new ResponseData();
      $responseData->hideElement($form->id);
      $responseData->showElement($this->basket->ui->getRequestUI()->successMessageId);
      $responseData->addEvent('purchase', $order);
      $form->responseSuccess($responseData);
    }
  }

  public function actionRepeatOrder()
  {
    $data = Yii::app()->request->getPost($this->basket->keyCollection);
    $orderId = Arr::get($data, 'order-id');

    try
    {
      /**
       * @var OrderHistory $order
       */
      if( $order = OrderHistory::model()->findByPk($orderId) )
      {
        foreach($order->products as $orderProduct)
        {
          $data = array(
            'type' => 'product',
            'id' => $orderProduct->history->product_id,
            'amount' => $orderProduct->count,
            'items' => array()
          );

          if( $options = $orderProduct->getItems('ProductOption') )
          {
            foreach($options as $option)
            {
              $data['items']['options'][] = array('id' => $option->pk, 'type' => $option->type);
            }
          }

          if( $ingredients = $orderProduct->getItems('ProductIngredientAssignment') )
          {
            foreach($ingredients as $ingredient)
            {
              $data['items']['ingredients'][] = array(
                'id' => $ingredient->pk,
                'type' => $ingredient->type,
                'amount' => $ingredient->amount
              );
            }
          }
          $this->basket->collection->add($data);
        }

        $this->renderAjax();
      }
    }
    catch(CHttpException $e)
    {
      $e->handled = true;
      throw new CHttpException(500, 'Ошибка. Невозможно выполнить повтрный заказ');
    }
  }

  protected function processBasketAction()
  {
    $collection = $this->basket->collection;
    $request = Yii::app()->request;
    $data = $request->getPost($collection->keyCollection);
    $action = $request->getPost('action');

    if( $data && $action )
    {
      switch($action)
      {
        case 'remove':
          $index = Arr::get($data, 'index');

          if( is_null($index) )
            $index = $collection->getIndex($data);

          if( is_null($index) || !$collection->exists($index) )
            throw new CHttpException(500, 'Данный продукт уже удален. Обновите страницу.');

          $collection->remove($index);
          break;

        case 'changeAmount':
          if( !$collection->exists($data['index']) )
            throw new CHttpException(500, 'Продукт не найден. Обновите страницу.');
          $amount = intval($data['amount']);
          $collection->changeAmount($data['index'], $amount > 0 ? $amount : 1);
          break;

        case 'changeItems':
          if( !$collection->exists($data['index']) )
            throw new CHttpException(500, 'Продукт не найден. Обновите страницу.');

          $items = Arr::get($collection[$data['index']]->getCollectionElement()->toArray(), 'items', array());
          $items = $data;
          $collection->changeItems($data['index'], $items);
          break;

        case 'add':
          $collection->add($data);
          break;
      }
    }
  }

  protected function renderAjax()
  {
      $this->renderPartial('/_basket_header');
      $this->renderPanel();

      $request = Yii::app()->request;
      switch ($request->getPost('action'))
      {
          case 'add':
              $collection = $this->basket->collection;
              $data = $request->getPost($collection->keyCollection);
              $data['index'] = $collection->getIndex($data);
              /** @var Product $object */
              /** @var \argilla\collection\base\FCollectionElement $element */
              $object = $collection[$data['index']];
              $element = $object->getCollectionElement();
              $this->renderPartial('/popups/_basket_success', ['articul' => $object->articul, 'amount' => $element->amount, 'unit' => $object->size()->getUnit()]);
              break;
      }


  }

  private function renderPanel()
  {
    if( $this->renderPanel )
      $this->renderPartial('/panel/panel');
  }

  private function extendOrderData(\argilla\order\domains\Order $order)
  {
    if( $roistatCookie = Yii::app()->request->cookies['roistat_visit'] )
    {
      $order->setCustomField('roistat', $roistatCookie->value);
    }

    if( $actionpayCookie = Yii::app()->request->cookies['actionpay'] )
    {
      $order->setExternal('actionpay', $actionpayCookie->value);
    }

    if( $advertiseCookie = Yii::app()->request->cookies['advertiseUid'] )
    {
      $order->setExternal('advertise', $advertiseCookie->value);
    }
  }
}