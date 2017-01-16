<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * Данный слушатель подписывается на событие controller.beforeRender
 * и регистрирует пользовательские переменные для google tag manager:
 * в head страницы появляется контейнер данных dataLayer
 */
class TagManagerListener extends \League\Event\AbstractListener
{
  /**
   * @param \League\Event\EventInterface $event
   * @param \CEvent $param
   */
  public function handle(\League\Event\EventInterface $event, $param = null)
  {
    /** @var FController $controller */
    $controller = $param->sender;
    switch($controller->route)
    {
      case 'index/index':
        $this->eventIndexPage($param);
        break;
      case 'product/section':
        $this->eventSectionPage($param);
        break;
      case 'product/type':
        $this->eventSectionPage($param);
        break;
      case 'product/one':
        $this->eventProductPage($param);
        break;
      case 'order/firstStep':
        $this->eventOrderPage($param);
        break;
      case 'order/thirdStep':
        $this->eventOrderSuccess($param);
        break;
    }
  }

  /**
   * Главная страница
   * @param CEvent $event
   */
  public function eventIndexPage(CEvent $event)
  {
    Yii::app()->tagmanager->set('event', 'eventIndexPage');
  }

  /**
   * Разводная страница
   * @param CEvent $event
   */
  public function eventSectionPage(CEvent $event)
  {
    Yii::app()->tagmanager->set('event', 'eventSectionPage');

    /** @var \ProductSection $model*/
    $model = $event->params['data']['model'];
    Yii::app()->tagmanager->set('section.id', $model->bitrix_id);
  }

  /**
   * Страница карточки товара
   * @param CEvent $event
   */
  public function eventProductPage(CEvent $event)
  {
    Yii::app()->tagmanager->set('event', 'eventProductPage');

    /** @var \Product $model */
    $model = $event->params['data']['model'];
    Yii::app()->tagmanager->set('product', [
      'id' => $model->id,
      'price' => $model->getPrice(),
      'url' => $model->getUrl(true),
      'name' => $model->getHeader(),
    ]);
  }

  /**
   * Страница оформления заказа
   * @param CEvent $event
   */
  public function eventOrderPage(CEvent $event)
  {
    Yii::app()->tagmanager->set('event', 'eventOrderPage');
    $products = [];
    foreach(\Yii::app()->controller->basket->collection->getIterator() as $product)
      $products[] = ['id' => $product->id, 'count' => $product->collectionAmount];
    Yii::app()->tagmanager->set('basket.items', $products);
  }

  /**
   * Страница успешного оформления заказа
   * @param CEvent $event
   */
  public function eventOrderSuccess(CEvent $event)
  {
    Yii::app()->tagmanager->set('event', 'eventOrderSuccess');

    /** @var \Order $order*/
    $order = $event->params['data']['order'];
    $products = [];

    foreach($order->products as $product)
      $products[] = ['id' => $product->id, 'count' => $product->count];

    Yii::app()->tagmanager->set('order.id', $order->id);
    Yii::app()->tagmanager->set('order.totalSum', $order->getTotalSum());
    Yii::app()->tagmanager->set('order.items', $products);
  }
}