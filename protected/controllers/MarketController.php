<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

use \Yandex\Market\Partner\Models\PostOrderAccept;
use \Yandex\Market\Partner\Models\Region as MarketRegion;
use SportivHelper as h;

class MarketController extends FController
{
  //TODO: Вхреначить фильтры HTTP запросов
  public function filters()
  {
    parent::filters();
    /*
    return [
      'marketAccessControl + cart, orderAccept, orderStatus',
    ];
    */
  }

  /**
   * Передает магазину корзину покупателя и запрашивает актуальную информацию по товарам в корзине:
   *  цену и наличие товаров;
   *  опции доставки, доступные для указанной корзины товаров и региона доставки;
   *  доступные способы оплаты.
   */
  public function actionCart()
  {
    $json = file_get_contents("php://input");
    //$json = '{"cart":{"currency":"RUR","items":[{"feedId":325514,"offerId":"167307","feedCategoryId":"2910","offerName":"Бандана Cube Multi Headband Blackline","count":1},{"feedId":325514,"offerId":"217767","feedCategoryId":"3725","offerName":"Рюкзак Novatour Витим 80 V2 рюкзак Синий","count":1},{"feedId":325514,"offerId":"229597","feedCategoryId":"2697","offerName":"Велосипед Cube Aim Pro 27,5 (2016)","count":1},{"feedId":325514,"offerId":"236851","feedCategoryId":"2709","offerName":"Велосипед Le Grand Pave 1 (2016)","count":1},{"feedId":325514,"offerId":"112989","feedCategoryId":"2896","offerName":"Ботинки для беговых лыж Fischer Xc Comfort","count":1},{"feedId":325514,"offerId":"167403","feedCategoryId":"2910","offerName":"Бандана Buff Original","count":1}],"delivery":{"region":{"id":213,"name":"Москва","type":"CITY","parent":{"id":1,"name":"Москва и Московская область","type":"SUBJECT_FEDERATION","parent":{"id":3,"name":"Центральный федеральный округ","type":"COUNTRY_DISTRICT","parent":{"id":225,"name":"Россия","type":"COUNTRY"}}}},"address":{"country":"Россия","city":"Москва","street":"ленина","house":"1"}}}}';

    $request = (new \Yandex\Market\Partner\Models\PostCartRequest())->fromJson($json);

    //Ответ магазина Маркету
    $cart = new \Yandex\Market\Partner\Models\CartResponse();

    $paymentMethods = [];
    $paymentMethods[] = \Yandex\Market\Partner\PartnerClient::PAYMENT_METHOD_YANDEX;

    //Если регион доставки москва
    try
    {
      if( $request->getCart()->getDelivery()->getRegion()->getName() == 'Москва' )
        $paymentMethods[] = \Yandex\Market\Partner\PartnerClient::PAYMENT_METHOD_CASH_ON_DELIVERY;
    }
    catch(Exception $e)
    {
    }

    //Опции доставки, доступные для корзины.
    $deliveryOptions = new \Yandex\Market\Partner\Models\DeliveryOptions();
    $items = new \Yandex\Market\Partner\Models\Items();

    /** @var \Yandex\Market\Partner\Models\Item $i */
    foreach($request->getCart()->getItems() as $key => $i)
    {
      $product = $this->getProductById($i->getOfferId());
      if( $product === false )
        continue;

      $items->add([
        'feedId' => (int)$i->getFeedId(),
        'offerId' => $product['id'],
        'price' => (int)$product['price'],
        'offerName' => $i->getOfferName(),
        'count' => $product['totalAmount'],
        'delivery' => true,
      ]);

      //Информацию о доставке добавляем только 1 раз
      //По-хорошему вынести это в отдельный OrderDeliveryCalc
      if( $deliveryOptions->count() > 0 )
        continue;

      if( $product['delivery']['pickup'] )
      {
        $deliveryOptions->add([
          'id' => (string)OrderDeliveryType::SELF_DELIVERY,
          'type' => \Yandex\Market\Partner\PartnerClient::DELIVERY_TYPE_PICKUP,
          'serviceName' => 'Самовывоз из магазина',
          'price' => 0,
          'outlets' => [
            ['id' => 304278],
          ],
          'dates' => [
            'fromDate' => date('d-m-Y', strtotime('+1 day')),
          ],
        ]);
      }

      $availableOnMainStock = SportivHelper::isRemaindersOnMainStock($product['remainders']);
      $dateRange = new \Yandex\Market\Partner\Models\DatesRange();
      if( $availableOnMainStock )
      {
        $dateRange->setFromDate(date('d-m-Y', strtotime('+1 day')));
      }
      else
      {
        $dateRange->setFromDate(date('d-m-Y', strtotime('+2 day')));
        $dateRange->setToDate(date('d-m-Y', strtotime('+4 day')));
      }
      $deliveryOptions->add([
        'id' => (string)OrderDeliveryType::DELIVERY_REGION,
        'type' => \Yandex\Market\Partner\PartnerClient::DELIVERY_TYPE_DELIVERY,
        'serviceName' => (int)$product['delivery']['price'] === 0 ? 'Курьерская доставка бесплатно' : 'Курьерская доставка',
        'price' => $product['delivery']['price'],
        'dates' => $dateRange,
      ]);
    }

    $cart->setItems($items)
      ->setPaymentMethods($paymentMethods)
      ->setDeliveryOptions($deliveryOptions);

    $response = new \Yandex\Market\Partner\Models\PostCartResponse();
    $response->setCart($cart);

    header('Content-Type: application/json');
    echo $response->toJson();
  }

  /**
   * Передает магазину новый оформленный заказ и запрашивает либо подтверждение принятия заказа, либо отказ от заказа.
   * Заказ передается без информации о покупателе. Персональная информация покупателя
   * становится доступна только после подтверждения принятия заказа.
   */
  public function actionOrderAccept()
  {
    $json = file_get_contents("php://input");
    //$json = '{"order":{"id":943035,"fake":true,"currency":"RUR","delivery":{"type":"DELIVERY","price":0,"serviceName":"Курьерская доставка бесплатно","id":"4","shopDeliveryId":"4","dates":{"fromDate":"06-10-2016","toDate":"08-10-2016"},"region":{"id":213,"name":"Москва","type":"CITY","parent":{"id":1,"name":"Москва и Московская область","type":"SUBJECT_FEDERATION","parent":{"id":3,"name":"Центральный федеральный округ","type":"COUNTRY_DISTRICT","parent":{"id":225,"name":"Россия","type":"COUNTRY"}}}},"address":{"country":"Россия","city":"Москва","street":"ленина","house":"1"}},"items":[{"feedId":325514,"offerId":"233534","feedCategoryId":"2696","offerName":"Велосипед Kross Hexagon X6 (2016)","price":26490,"count":1,"delivery":true},{"feedId":325514,"offerId":"231165","feedCategoryId":"2830","offerName":"Гриф прямой 4007lw 120 см d-26","price":1190,"count":1,"delivery":true}]}}';
    $response = new \Yandex\Market\Partner\Models\PostOrderAcceptResponse();
    $request = new \Yandex\Market\Partner\Models\PostOrderAccept();
    $request->fromJson($json);
    $acceptOrder = new \Yandex\Market\Partner\Models\AcceptOrder();

    $order = Order::model()->findByAttributes(['market_id' => $request->getOrder()->getId()]);
    if( !$order )
      $order = new Order();
    $order->setScenario('market');
    $address = implode(' ', $request->getOrder()->getDelivery()->getAddress()->toArray());
    $order->setAttributes([
      'market_id' => $request->getOrder()->getId(),
      'type' => 'market',
      'address' => $address,
    ]);

    $this->basket->clear();

    /** @var \Yandex\Market\Partner\Models\Item $i */
    foreach($request->getOrder()->getItems() as $i)
    {
      $model = Product::model()->with('offerRelations')->findByPk((int)$i->getOfferId());

      $offers = array_filter($model->offerRelations, function ($offer) use ($i)
      {
        return $offer->price == $i->getPrice();
      });

      /** @var Product $offer */
      $offer = empty($offers) ? $model : reset($offers);
      $offer->collectionElement->setCollectionAmount($i->getCount());
      $this->basket->add($offer);
    }

    if( $order->save() )
    {
      $acceptOrder->setId($order->id);
      $acceptOrder->setAccepted(true);
    }
    else
    {
      $acceptOrder->setAccepted(false);
    }

    $response->setOrder($acceptOrder);
    header('Content-Type: application/json');
    echo $response->toJson();
  }

  /**
   * Уведомляет магазин о смене статуса заказа.
   */
  public function actionOrderStatus()
  {
    $json = file_get_contents("php://input");
    //$json = '{"order":{"id":945705,"fake":true,"currency":"RUR","status":"PROCESSING","creationDate":"05-10-2016 10:48:33","itemsTotal":31980,"total":32380,"delivery":{"type":"DELIVERY","price":400,"serviceName":"Курьерская доставка","id":"4","shopDeliveryId":"4","dates":{"fromDate":"07-10-2016","toDate":"09-10-2016","reservedUntil":"09-10-2016"},"region":{"id":213,"name":"Москва","type":"CITY","parent":{"id":1,"name":"Москва и Московская область","type":"SUBJECT_FEDERATION","parent":{"id":3,"name":"Центральный федеральный округ","type":"COUNTRY_DISTRICT","parent":{"id":225,"name":"Россия","type":"COUNTRY"}}}},"address":{"country":"Россия","city":"Москва","street":"SHOGO ","house":"1","block":"1","entrance":"4","floor":"3","apartment":"803","recipient":"TEST SHOGO","phone":"+7 (953) 424-3567"}},"buyer":{"id":"ThWb0rOFvauAVZMPXiclUQ==","lastName":"SHOGO","firstName":"TEST","phone":"+7 (953) 424-3567","email":"magsportiv@yandex.ru"},"items":[{"feedId":325514,"offerId":"217767","feedCategoryId":"3725","offerName":"Рюкзак Novatour Витим 80 V2 рюкзак Синий","price":3990,"count":1},{"feedId":325514,"offerId":"236851","feedCategoryId":"2709","offerName":"Велосипед Le Grand Pave 1 (2016)","price":27990,"count":1}],"notes":"эйяфьядлайёкюдль"}}';
    $request = (new \Yandex\Market\Partner\Models\PostOrderStatus())->fromJson($json);

    $user = $request->getOrder()->getBuyer();
    $order = (new DaoOrder())->getOrderByAttribute(['market_id' => $request->getOrder()->getId()]);

    if( !$order )
      throw new CHttpException(404, 'Заказ не найден');

    $data = [
      'email' => $user->getEmail(),
      'phone' => $user->getPhone(),
      'name' => $user->getLastName().' '.$user->getFirstName(),
      'status_export' => 'wait',
    ];

    (new DaoOrder())->updateOrder($data, $order['id']);
  }

  public function filterMarketAccessControl($filterChain)
  {
    if( !Yii::app()->getRequest()->getIsPostRequest() )
      throw new CHttpException(400, Yii::t('yii', 'Your request is invalid.'));

    $token = Yii::app()->getRequest()->getParam('auth-token');
    if( $token !== '54000001F651202A' )
      throw new CHttpException(400, Yii::t('yii', 'Your request is invalid.'));

    $filterChain->run();
  }

  /**
   * @param integer $marketId
   * @param \Yandex\Market\Partner\Models\Items $items
   * @param \Yandex\Market\Partner\Models\Address $address
   * @param \Yandex\Market\Partner\Models\Buyer $buyer
   *
   * @return bool
   */
  protected function saveOrder($marketId, $items, $address = null, $buyer = null)
  {
    $this->basket->clear();

    $order = new Order();
    $order->setScenario('market');
    $order->setAttributes([
      'market_id' => $marketId,
      'type' => 'market',
      'status_export' => 'exported',
    ]);

    foreach($items as $item)
    {
      $model = Product::model()->with('offerRelations')->findByPk($item->getOfferId());
      $offers = array_filter($model->offerRelations, function ($offer) use ($item)
      {
        return $offer->price == $item->getPrice();
      });
      $offer = empty($offers) ? $model : reset($offers);
      $offer->collectionElement->setCollectionAmount($item->getCount());
      $this->basket->add($offer);
    }

    if( $buyer )
    {
      $order->setAttributes([
        'email' => $buyer->getEmail(),
        'phone' => $buyer->getPhone(),
        'name' => $buyer->getLastName().' '.$buyer->getFirstName(),
      ]);
    }
    if( $address )
    {
      $order->setAttributes([
        'address' => implode(' ', $address->toArray()),
      ]);
    }

    return $order->save();
  }

  protected function getProductById($id)
  {
    $delivery = [];

    $product = Yii::app()->db->createCommand()
      ->select('*')
      ->from('{{product}}')
      ->where('id = :id AND price > 0 AND dump = 1', [':id' => $id])
      ->queryRow();
    if( empty($product) )
      return false;

    //Привязки
    $assignments = Yii::app()->getDb()->createCommand()
      ->select('*')
      ->from('{{product_assignment}}')
      ->where('product_id = :id', [':id' => $id])
      ->queryAll();
    $product['assignment'] = reset($assignments);
    unset($assignments);

    //Забираем торговые предложения
    $offers = Yii::app()->db->createCommand()
      ->select('*')
      ->from('{{product_offer}}')
      ->where('product_id = :id', [':id' => $id])
      ->queryAll();
    if( empty($offers) )
      return false;
    $product['offers'] = $offers;
    unset($offers);

    //Получаем остатки на складах
    $remainders = Yii::app()->db->createCommand()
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
    $delivery['price'] = $this->getDeliveryPrice($product['assignment'], $product['price']);
    $product['delivery'] = $delivery;

    return $product;
  }

  protected function getDeliveryPrice($a, $price)
  {
    //Расчитываем стоимость доставки
    $deliveryPrice = 400;

    //если товар относится к зима, акт.отд или туризм
    if( in_array($a['partition_id'], [h::PARTITION_ID_WINTER, h::PARTITION_ID_ACTIVE, h::PARTITION_ID_TOURISM]) )
    {
      return (int)$price >= 7500 ? 0 : $deliveryPrice;
    }

    //раздел фитнес
    if( in_array($a['partition_id'], [h::PARTITION_ID_FITNESS]) )
    {
      return (int)$price >= 15000 ? 0 : $deliveryPrice;
    }

    //велосипеды доставляются бесплатно. Сопутка от 10 т.р.
    if( in_array($a['partition_id'], [h::PARTITION_ID_BIKES]) )
    {
      if( $a['section_id'] == h::SECTION_ID_BIKE )
        return 0;

      return (int)$price >= 10000 ? 0 : $deliveryPrice;
    }

    return $deliveryPrice;
  }
}