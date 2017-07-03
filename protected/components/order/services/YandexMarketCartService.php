<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\order\services;

use SportivHelper;

use Yandex\Market\Partner\Models\CartRequest;
use Yandex\Market\Partner\PartnerClient;
use Yandex\Market\Partner\Models\Items;
use Yandex\Market\Partner\Models\DeliveryOptions;
use Yandex\Market\Partner\Models\DatesRange;

class YandexMarketCartService
{
  /** @var  CartRequest */
  private $cart;

  /** @var array Элементы корзины маркета которые в наличии */
  private $availableItems = [];

  /**
   * @param CartRequest $cart
   */
  public function __construct(CartRequest $cart)
  {
    $this->cart = $cart;
  }

  public function getPaymentMethods()
  {
    $paymentMethods = [
      PartnerClient::PAYMENT_METHOD_CASH_ON_DELIVERY,
      PartnerClient::PAYMENT_METHOD_CARD_ON_DELIVERY,
    ];
    return $paymentMethods;
  }

  public function getDeliveryOptions()
  {
    $deliveryOptions = new DeliveryOptions();
    $product = reset($this->availableItems);
    $availableOnMainStock = SportivHelper::isRemaindersOnMainStock($product['remainders']);
    $orderBefore4 = (int) date('H') < 16 ? true : false;

    if( $product['delivery']['pickup'] )
    {
      $deliveryOptions->add([
        'id' => (string)\OrderDeliveryType::SELF_DELIVERY,
        'type' => PartnerClient::DELIVERY_TYPE_PICKUP,
        'serviceName' => 'Самовывоз из магазина',
        'price' => 0,
        'outlets' => [
          ['id' => 304278],
        ],
        'dates' => [
          'fromDate' => $orderBefore4 ? date('d-m-Y') : date('d-m-Y', strtotime('+1 day')),
        ],
      ]);
    }

    $dateRange = new DatesRange();
    if( $availableOnMainStock )
    {
      if( $orderBefore4 )
        $dateRange->setFromDate(date('d-m-Y', strtotime('+1 day')));
      else
        $dateRange->setFromDate(date('d-m-Y', strtotime('+2 day')));
    }
    else
    {
      if( $orderBefore4 )
        $dateRange->setFromDate(date('d-m-Y', strtotime('+2 day')))->setToDate(date('d-m-Y', strtotime('+4 day')));
      else
        $dateRange->setFromDate(date('d-m-Y', strtotime('+3 day')))->setToDate(date('d-m-Y', strtotime('+5 day')));
    }

    $deliveryOptions->add([
      'id' => (string)\OrderDeliveryType::DELIVERY_REGION,
      'type' => PartnerClient::DELIVERY_TYPE_DELIVERY,
      'serviceName' => (int)$product['delivery']['price'] === 0 ? 'Курьерская доставка бесплатно' : 'Курьерская доставка',
      'price' => $product['delivery']['price'],
      'dates' => $dateRange,
    ]);
    return $deliveryOptions;
  }

  public function getAvailableItems()
  {
    $items = new Items();

    foreach( $this->cart->getItems() as $key => $i )
    {
      $product = $this->getProductById($i->getOfferId());
      if( $product === false )
        continue;

      $this->availableItems[] = $product;

      $items->add([
        'feedId' => (int)$i->getFeedId(),
        'offerId' => $product['id'],
        'price' => (int)$product['price'],
        'offerName' => $i->getOfferName(),
        'count' => $product['totalAmount'],
        'delivery' => true,
      ]);
    }
    return $items;
  }

  protected function getProductById($id)
  {
    $delivery = [];

    $product = \Yii::app()->db->createCommand()
      ->select('*')
      ->from('{{product}}')
      ->where('id = :id AND price > 0 AND dump = 1', [':id' => $id])
      ->queryRow();

    if( empty($product) )
      return false;

    //Привязки
    $assignments = \Yii::app()->getDb()->createCommand()
      ->select('*')
      ->from('{{product_assignment}}')
      ->where('product_id = :id', [':id' => $id])
      ->queryAll();

    $product['assignment'] = reset($assignments);
    unset($assignments);

    //Забираем торговые предложения
    $offers = \Yii::app()->db->createCommand()
      ->select('*')
      ->from('{{product_offer}}')
      ->where('product_id = :id', [':id' => $id])
      ->queryAll();

    if( empty($offers) )
      return false;

    $product['offers'] = $offers;
    unset($offers);

    //Получаем остатки на складах
    $remainders = \Yii::app()->db->createCommand()
      ->select('o.id as offer_id, o.product_id, w.sync_id as warehouse_id, w.name as warehouse_name, r.amount')
      ->from('{{remainder}} AS r')
      ->leftJoin('{{product_offer}} AS o', 'o.sync_id = r.offer_sync_id')
      ->leftJoin('{{warehouse}} as w', 'w.sync_id = r.warehouse_sync_id')
      ->where('o.product_id = :id', [':id' => $id])
      ->queryAll();

    //Забираем только то что в наличии.
    $remainders = array_filter($remainders, function ($value)
    {
      return (int)$value['amount'] > 0;
    });
    $product['remainders'] = $remainders;
    unset($remainders);

    //Общее количество товара на складах
    $totalAmount = 0;
    array_map(function ($remainder) use (&$totalAmount)
    {
      $totalAmount += (int)$remainder['amount'];
    }, $product['remainders']);
    $product['totalAmount'] = $totalAmount;
    unset($totalAmount);

    //Если товар есть на Орджоникидзе, то отмечаем возможность самовывоза
    $isPickup = false;
    array_map(function ($remainder) use (&$isPickup)
    {
      $isPickup |= in_array($remainder['warehouse_id'], [SportivHelper::WAREHOUSE_SYNC_ID_ORDZHONIKIDZE]);
    }, $product['remainders']);
    $delivery['pickup'] = (bool)$isPickup;
    unset($isPickup);
    $delivery['price'] = SportivHelper::getDeliveryPrice($product['id'], $product['assignment']['partition_id'], $product['price']);
    $product['delivery'] = $delivery;

    return $product;
  }
}