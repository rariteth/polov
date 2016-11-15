<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\ext\order\services;

use argilla\ext\order\domains\Payment;
use argilla\ext\order\factory\YandexMarketFactory;
use Yandex\Market\Partner\Models\Order;

class YandexMarketOrderService
{
  /** @var  \Yandex\Market\Partner\Models\Order */
  private $order;

  /**
   * @param Order $order
   */
  public function __construct(Order $order)
  {
    $this->order = $order;
  }

  public function getOrderStatus()
  {
    return YandexMarketFactory::createStatus();
  }

  public function getOrderDelivery()
  {
    return YandexMarketFactory::createDelivery($this->order->getDelivery());
  }

  public function getOrderBuyer()
  {
    return YandexMarketFactory::createBuyer($this->order->getBuyer());
  }

  public function getOrderProducts()
  {
    $products = [];
    foreach($this->order->getItems() as $item)
    {
      $model = \Product::model()->with('offerRelations')->findByPk($item->getOfferId());
      $offers = array_filter($model->offerRelations, function ($offer) use ($item)
      {
        return $offer->price == $item->getPrice();
      });
      $offer = empty($offers) ? $model : reset($offers);
      $product = YandexMarketFactory::createItem($item);
      $product->setType($offer instanceof \Product ? 'Product' : 'ProductOffer');
      $product->setOwnerId($offer->id);
      $product->setGuid($offer->getGetExternalId());
      $product->setArticul($offer->articul);
      $product->setUrl($offer->getUrl(true));
      $product->calcSum();
      $products[] = $product;
    }
    return $products;
  }

  public function getOrder()
  {
    $order = YandexMarketFactory::createOrder($this->order);
    $order->setStatus($this->getOrderStatus());
    if(!empty($this->order->getDelivery()))
      $order->setDelivery($this->getOrderDelivery());
    if(!empty($this->order->getBuyer()))
      $order->setBuyer($this->getOrderBuyer());

    if(!empty($this->order->getPaymentMethod()))
      $order->setPayment(YandexMarketFactory::createPayment($this->order->getPaymentMethod()));
    else
      $order->setPayment(YandexMarketFactory::createPayment(['typeId' => Payment::TYPE_CASH]));

    $order->setProducts($this->getOrderProducts());
    $order->calcSum();
    return $order;
  }
}