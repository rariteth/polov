<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\ext\order\factory;


use argilla\ext\order\domains\Delivery;
use argilla\ext\order\domains\Buyer;
use argilla\ext\order\domains\Payment;
use argilla\ext\order\domains\Status;
use argilla\ext\order\domains\Product;
use argilla\ext\order\domains\Order;

use Yandex\Market\Partner\Models\Buyer as MarketBuyer;
use Yandex\Market\Partner\Models\Delivery as MarketDelivery;
use Yandex\Market\Partner\Models\Item as MarketItem;
use Yandex\Market\Partner\Models\Order as MarketOrder;
use Yandex\Market\Partner\PartnerClient;

class YandexMarketFactory
{
  public static function createBuyer(MarketBuyer $buyer)
  {
    $model = new Buyer();
    $model->setName($buyer->getFirstName() . ' ' . $buyer->getLastName() . ' ' . $buyer->getMiddleName());
    $model->setEmail($buyer->getEmail());
    $model->setPhone($buyer->getPhone());
    return $model;
  }

  public static function createDelivery(MarketDelivery $delivery)
  {
    $model = new Delivery();
    if($delivery->getType() === PartnerClient::DELIVERY_TYPE_PICKUP)
    {
      $model->setSum(0)->setTypeId(Delivery::TYPE_SELF);
      return $model;
    }
    $model->setTypeId(Delivery::TYPE_MOSCOW);
    $model->setSum($delivery->getPrice());

    $address = $delivery->getAddress();
    $address = [
      $address->getPostcode() ? " индекс: {$address->getPostcode()} " : '',
      $address->getCountry() ? " {$address->getCountry()} " : ' ',
      $address->getCity() ? " г. {$address->getCity()} " : '',
      $address->getStreet() ? " ул. {$address->getStreet()} " : '',
      $address->getSubway() ? " ст.метро {$address->getSubway()} " : '',
      $address->getHouse() ? " дом {$address->getHouse()} " : '',
      $address->getBlock() ? " корп. {$address->getBlock()} " : '',
      $address->getEntrance() ? " вход {$address->getEntrance()} " : '',
      $address->getEntryphone() ? " код домофона {$address->getEntryphone()}" : '',
      $address->getFloor() ? " этаж {$address->getFloor()} " : '',
      $address->getApartment() ? " кв. {$address->getApartment()} " : '',
    ];
    $address = join('', $address);
    $model->setAddress($address);
    return $model;
  }

  public static function createPayment($method)
  {
    if($method == PartnerClient::PAYMENT_METHOD_CARD_ON_DELIVERY)
      return Payment::createFromArray(['typeId' => Payment::TYPE_CARD_ON_DELIVERY]);
    if($method == PartnerClient::PAYMENT_METHOD_CASH_ON_DELIVERY)
      return Payment::createFromArray(['typeId' => Payment::TYPE_CASH]);
    if($method == PartnerClient::PAYMENT_METHOD_YANDEX)
      return Payment::createFromArray(['typeId' => Payment::TYPE_ECASH]);

    return Payment::createFromArray(['typeId' => Payment::TYPE_CASH]);
  }

  public static function createStatus()
  {
    $model = new Status();
    $model->setStatusExport(Status::EXPORT_STATUS_NOT_READY);
    return $model;
  }

  public static function createItem(MarketItem $item)
  {
    $model = new Product();
    $model->setType('Product');
    $model->setOwnerId($item->getOfferId());
    $model->setName($item->getOfferName());
    $model->setPrice($item->getPrice());
    $model->setCount($item->getCount());
    return $model;
  }

  public static function createOrder(MarketOrder $order)
  {
    $model = new Order();
    $model->setExternal('market', $order->getId());

    $comment = 'Заказ от партнера: ' . PHP_EOL . "YandexMarket  id: {$order->getId()} " . PHP_EOL . '---------' . PHP_EOL;
    $comment .= 'Комментарий покупателя:' . PHP_EOL . $order->getNotes() . PHP_EOL . '---------' . PHP_EOL;

    $model->setComment($comment);
    $model->setStatus(static::createStatus());
    if($order->getDelivery())
      $model->setDelivery(static::createDelivery($order->getDelivery()));
    if($order->getBuyer())
      $model->setBuyer(static::createBuyer($order->getBuyer()));
    if($order->getPaymentMethod())
      $model->setPayment(static::createPayment($order->getPaymentMethod()));

    foreach($order->getItems() as $item)
      $model->addProduct(static::createItem($item));

    return $model;
  }
}