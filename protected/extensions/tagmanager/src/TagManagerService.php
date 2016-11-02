<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\ext\tagmanager;

class TagManagerService
{
  public function eventIndexPage(\CEvent $event)
  {
    \Yii::app()->tagmanager->set('event', 'eventIndexPage');
  }

  public function eventSectionPage(\CEvent $event)
  {
    \Yii::app()->tagmanager->set('event', 'eventSectionPage');

    /** @var \ProductSection $model*/
    $model = $event->params['data']['model'];
    \Yii::app()->tagmanager->set('section.id', $model->bitrix_id);
  }

  public function eventProductPage(\CEvent $event)
  {
    \Yii::app()->tagmanager->set('event', 'eventProductPage');

    /** @var \Product $model */
    $model = $event->params['data']['model'];
    \Yii::app()->tagmanager->set('product', [
      'id' => $model->id,
      'price' => $model->getPrice(),
      'url' => $model->getUrl(true),
      'name' => $model->getHeader(),
    ]);
  }

  public function eventOrderPage(\CEvent $event)
  {
    \Yii::app()->tagmanager->set('event', 'eventOrderPage');
    $products = [];
    foreach(\Yii::app()->controller->basket as $product)
      $products[] = ['id' => $product->id, 'count' => $product->collectionAmount];
    \Yii::app()->tagmanager->set('basket.items', $products);
  }

  public function eventOrderSuccess(\CEvent $event)
  {
    \Yii::app()->tagmanager->set('event', 'eventOrderSuccess');

    /** @var \Order $order*/
    $order = $event->params['data']['order'];
    $products = [];

    foreach($order->products as $product)
      $products[] = ['id' => $product->id, 'count' => $product->count];

    \Yii::app()->tagmanager->set('order.id', $order->id);
    \Yii::app()->tagmanager->set('order.totalSum', $order->getTotalSum());
    \Yii::app()->tagmanager->set('order.items', $products);
  }
}