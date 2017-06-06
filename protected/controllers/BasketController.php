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
  private $renderPanel = true;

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
      $this->changeExternalOrderType($order);

      $repository = new \argilla\order\repository\OrderRepository();
      $repository->createOrder($order);
      $order = $repository->getOrderById($order->getId());

      Yii::app()->attachEventHandler('onEndRequest', function (CEvent $event) use ($order)
      {
        Yii::app()->eventManager->trigger(EventManager::FAST_ORDER_AFTER_RENDER, $order);
      });

      Yii::app()->notification->send('FastOrderBackend', ['order' => $order], null, 'backend');
      Yii::app()->notification->send('FastOrder', ['model' => $order], $order->getBuyer()->getEmail());

      $responseData = new ResponseData();
      $responseData->hideElement($form->id);
      $responseData->showElement($this->basket->ui->getFastOrderUI()->successMessageId);
      $responseData->setEvent('response.success', ['form' => $form->id]);

      //$responseData->call('eventFastOrderSuccess', ['order' => $this->getOrderDataForEvent($order)]);

      Yii::app()->response->json($responseData);
      /*      echo CJSON::encode([
          'status' => 'ok',
          'hideElements' => [$form->id, 'rent-form'],
          'showElements' => [$this->basket->ui->getFastOrderUI()->successMessageId, 'rent-form-success'],
          'callbacks' => [
            'eventFastOrderSuccess' => ['order' => $orderData],
          ],
        ]);

        Yii::app()->end();*/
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

      $repository = new \argilla\order\repository\OrderRepository();
      $repository->createOrder($order);
      $order = $repository->getOrderById($order->getId());

      Yii::app()->notification->send('RequestProductBackend', ['order' => $order], null, 'backend');
      Yii::app()->notification->send('RequestProductOrder', ['model' => $order], $order->getBuyer()->getEmail());

      echo CJSON::encode([
        'status' => 'ok',
        'hideElements' => [$form->id, 'rent-form'],
        'showElements' => [$this->basket->ui->getRequestUI()->successMessageId, 'rent-form-success'],
      ]);
      Yii::app()->end();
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
  }

  private function renderPanel()
  {
    if( $this->renderPanel )
      $this->renderPartial('/panel/panel');
  }

  private function changeExternalOrderType(\argilla\order\domains\Order $order)
  {
    if( $actionpayCookie = Yii::app()->request->cookies['actionpay'] )
    {
      $order->setExternal('actionpay', $actionpayCookie->value);
    }

    if( $advertiseCookie = Yii::app()->request->cookies['advertiseUid'] )
    {
      $order->setExternal('advertise', $advertiseCookie->value);
    }
  }

  /*  private function getOrderDataForEvent(\argilla\order\domains\Order $order)
  {
    $items = array_reduce($order->getProducts(), function ($items, $product) {

      $items[] = [
        'id' => $product->getId(),
        'price' => $product->getPrice(),
        'name' => $product->getName()
      ];

      return $items;
    }, []);


    $orderData = [
      'id' => $order->getId(),
      'totalSum' => $order->getTotalSum(),
      'items' => $items
    ];

    return $orderData;
  }*/
}