<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

use \Yandex\Market\Partner\Models\Region as MarketRegion;

class MarketController extends FController
{
  //TODO: Вхреначить фильтры HTTP запросов
  public function filters()
  {
    return parent::filters();
  }

  public function actionIndex()
  {
    $pr = $this->getProductById('228631');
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
    $request = new \Yandex\Market\Partner\Models\CartRequest();
    $request->fromJson($json);

    //Ответ магазина Маркету
    $response = new \Yandex\Market\Partner\Models\CartResponse();

    $collectionItems = new \Yandex\Market\Partner\Models\Items();
    $deliveryOptions = new \Yandex\Market\Partner\Models\DeliveryOptions();



    /** @var \Yandex\Market\Partner\Models\Item $item */
    foreach($request->getItems() as $item )
    {
      $offer = new \Yandex\Market\Partner\Models\Item();
      $product = $this->getProductById($item->getFeedId());

      if($product == false)
        continue;


      $offer->setFeedId((int)$item->getFeedId());
      $offer->setOfferId($product['id']);
      $offer->setPrice($product['price']);
      $offer->setCount($item->getCount());
      $offer->setDelivery(true);

      $collectionItems->add($item);
    }

    $response->setItems($collectionItems);

    $payments = [];
    $payments[] = \Yandex\Market\Partner\PartnerClient::PAYMENT_METHOD_YANDEX;
    if($request->getDelivery()->getRegion()->getName() == 'Москва')
      $payments[] = \Yandex\Market\Partner\PartnerClient::PAYMENT_METHOD_CASH_ON_DELIVERY;
    $response->setPaymentMethods($payments);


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
    $request = new \Yandex\Market\Partner\Models\PostOrderAccept();
    $request->fromJson($json);

    $response = new \Yandex\Market\Partner\Models\PostOrderAcceptResponse();
    $order = new \Yandex\Market\Partner\Models\AcceptOrder();

    $model = new Order();

    $response->setOrder($order);
    header('Content-Type: application/json');
    echo $response->toJson();
  }

  /**
   * Уведомляет магазин о смене статуса заказа.
   */
  public function actionOrderStatus()
  {
    $json = file_get_contents("php://input");
    $request = new \Yandex\Market\Partner\Models\PostOrderStatus();
    $request->fromJson($json);
  }

  protected function getProductById($id)
  {
    $product = Yii::app()->db->createCommand()
      ->select('*')
      ->from('{{product}}')
      ->where('id = :id', [':id' => $id])
      ->queryRow();
    if(empty($product))
      return false;

    //Забираем торговые предложения
    $offers = Yii::app()->db->createCommand()
      ->select('*')
      ->from('{{product_offer}}')
      ->where('product_id = :id', [':id' => $id])
      ->queryAll();

    if(empty($offers))
      return false;

    //Получаем остатки на складах
    $remainders = Yii::app()->db->createCommand()
      ->select('o.id as offer_id, o.product_id, w.sync_id as warehouse_id, w.name as warehouse_name, r.amount')
      ->from('{{remainder}} AS r')
      ->leftJoin('{{product_offer}} AS o', 'o.sync_id = r.offer_sync_id')
      ->leftJoin('{{warehouse}} as w', 'w.sync_id = r.warehouse_sync_id')
      ->where('o.product_id = :id', [':id' => $id])
      ->queryAll();

    $remainders = array_filter($remainders, function($value) {
      return (int)$value['amount'] > 0;
    });

    $product['offers'] = $offers;
    $product['remainders'] = $remainders;

    return $product;
  }
}