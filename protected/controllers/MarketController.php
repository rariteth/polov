<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

use argilla\order\repository\OrderCommandRepository;
use argilla\order\mapper\OrderDataMapper;

class MarketController extends FController
{
  /** @var bool режим отладки */
  private $test = false;

  private $token = '54000001F651202A';

  /**
   * Тестовые данные
   * @var array
   */
  private $testData = [
    'cart' => '{"cart":{"currency":"RUR","items":[{"feedId":325514,"offerId":"167307","feedCategoryId":"2910","offerName":"Бандана Cube Multi Headband Blackline","count":1},{"feedId":325514,"offerId":"217767","feedCategoryId":"3725","offerName":"Рюкзак Novatour Витим 80 V2 рюкзак Синий","count":1},{"feedId":325514,"offerId":"229597","feedCategoryId":"2697","offerName":"Велосипед Cube Aim Pro 27,5 (2016)","count":1},{"feedId":325514,"offerId":"236851","feedCategoryId":"2709","offerName":"Велосипед Le Grand Pave 1 (2016)","count":1},{"feedId":325514,"offerId":"112989","feedCategoryId":"2896","offerName":"Ботинки для беговых лыж Fischer Xc Comfort","count":1},{"feedId":325514,"offerId":"167403","feedCategoryId":"2910","offerName":"Бандана Buff Original","count":1}],"delivery":{"region":{"id":213,"name":"Москва","type":"CITY","parent":{"id":1,"name":"Москва и Московская область","type":"SUBJECT_FEDERATION","parent":{"id":3,"name":"Центральный федеральный округ","type":"COUNTRY_DISTRICT","parent":{"id":225,"name":"Россия","type":"COUNTRY"}}}},"address":{"country":"Россия","city":"Москва","street":"ленина","house":"1"}}}}',
    'accept' => '{"order":{"id":1117676,"fake":true,"currency":"RUR","delivery":{"type":"DELIVERY","price":0,"serviceName":"Курьерская доставка бесплатно","id":"4","shopDeliveryId":"4","dates":{"fromDate":"03-11-2016","toDate":"05-11-2016"},"region":{"id":213,"name":"Москва","type":"CITY","parent":{"id":1,"name":"Москва и Московская область","type":"SUBJECT_FEDERATION","parent":{"id":3,"name":"Центральный федеральный округ","type":"COUNTRY_DISTRICT","parent":{"id":225,"name":"Россия","type":"COUNTRY"}}}},"address":{"country":"Россия","city":"Москва","subway":"Не знаю","street":"Неизвестная","house":"55","block":"66","floor":"1"}},"items":[{"feedId":325514,"offerId":"225197","feedCategoryId":"2696","offerName":"Велосипед Stinger Reload Xr 2.5 26 (2015)","price":19990,"count":1,"delivery":true},{"feedId":325514,"offerId":"242021","feedCategoryId":"2697","offerName":"Велосипед Merida BigSeven 800 27,5\' (2016)","price":102375,"count":1,"delivery":true}]}}',
    'status' => '{"order":{"id":1117676,"fake":true,"currency":"RUR","status":"PROCESSING","creationDate":"01-11-2016 15:03:54","itemsTotal":122365,"total":122365,"delivery":{"type":"DELIVERY","price":0,"serviceName":"Курьерская доставка бесплатно","id":"4","shopDeliveryId":"4","dates":{"fromDate":"03-11-2016","toDate":"05-11-2016"},"region":{"id":213,"name":"Москва","type":"CITY","parent":{"id":1,"name":"Москва и Московская область","type":"SUBJECT_FEDERATION","parent":{"id":3,"name":"Центральный федеральный округ","type":"COUNTRY_DISTRICT","parent":{"id":225,"name":"Россия","type":"COUNTRY"}}}},"address":{"country":"Россия","city":"Москва","subway":"Не знаю","street":"Неизвестная","house":"55","block":"66","entrance":"3","entryphone":"2","floor":"1","apartment":"77","recipient":"Леша Камушкин","phone":"+79611475656"}},"buyer":{"id":"ThWb0rOFvauAVZMPXiclUQ==","lastName":"Камушкин","firstName":"Леша","phone":"+79611475656","email":"magsportiv@yandex.ru"},"items":[{"feedId":325514,"offerId":"225197","feedCategoryId":"2696","offerName":"Велосипед Stinger Reload Xr 2.5 26 (2015)","price":19990,"count":1},{"feedId":325514,"offerId":"242021","feedCategoryId":"2697","offerName":"Велосипед Merida BigSeven 800 27,5\' (2016)","price":102375,"count":1}],"notes":"Нет его"}}',
  ];

  public function filters()
  {
    return $this->test ? [] : ['marketAccessControl + cart, orderAccept, orderStatus'];
  }

  public function filterMarketAccessControl($filterChain)
  {
    $token = Yii::app()->getRequest()->getParam('auth-token');
    if($token !== $this->token)
    {
      header("HTTP/1.0 403 Forbidden");
      Yii::app()->end();
    }
    $filterChain->run();
  }

  /**
   * Передает магазину корзину покупателя и запрашивает актуальную информацию по товарам в корзине:
   *  цену и наличие товаров;
   *  опции доставки, доступные для указанной корзины товаров и региона доставки;
   *  доступные способы оплаты.
   */
  public function actionCart()
  {
    $json = $this->test ? $this->testData['cart'] : file_get_contents("php://input");
    $request = (new \Yandex\Market\Partner\Models\PostCartRequest())->fromJson($json);
    $service = new \argilla\order\services\YandexMarketCartService($request->getCart());

    //Ответ магазина Маркету
    $cart = (new \Yandex\Market\Partner\Models\CartResponse())
      ->setItems($service->getAvailableItems())
      ->setPaymentMethods($service->getPaymentMethods())
      ->setDeliveryOptions($service->getDeliveryOptions());

    $response = (new \Yandex\Market\Partner\Models\PostCartResponse())->setCart($cart);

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
    $json = $this->test ? $this->testData['accept'] : file_get_contents("php://input");
    $request = (new \Yandex\Market\Partner\Models\PostOrderAccept())->fromJson($json);

    $repository = new OrderCommandRepository(new OrderDataMapper());
    $service = new \argilla\order\services\YandexMarketOrderService($request->getOrder(), $repository);

    $order = $repository->getOrderByCondition("type = 'market' and external_id = :id", [':id' => $request->getOrder()->getId()]);
    if($order === false)
    {
      $order = $repository->createOrder($service->getOrder());
    }

    $acceptOrder = new \Yandex\Market\Partner\Models\AcceptOrder();
    if($order->getId() == false)
      $acceptOrder->setAccepted(false);
    else
      $acceptOrder->setAccepted(true)->setId($order->getId());

    $response = new \Yandex\Market\Partner\Models\PostOrderAcceptResponse(['order' => $acceptOrder]);

    $response->setOrder($acceptOrder);
    header('Content-Type: application/json');
    echo $response->toJson();
  }

  /**
   * Уведомляет магазин о смене статуса заказа.
   */
  public function actionOrderStatus()
  {
    $json = $this->test ? $this->testData['status'] : file_get_contents("php://input");
    $request = (new \Yandex\Market\Partner\Models\PostOrderStatus())->fromJson($json);

    $repository = new OrderCommandRepository(new OrderDataMapper());
    $service = new \argilla\order\services\YandexMarketOrderService($request->getOrder(), $repository);

    $order = $repository->getOrderByCondition("type = 'market' and external_id = :id", [':id' => $request->getOrder()->getId()]);
    if(!$order)
      $order = $repository->createOrder($service->getOrder());
    if($buyer = $request->getOrder()->getBuyer())
      $order->setBuyer(\argilla\order\factory\YandexMarketFactory::createBuyer($buyer));
    if($delivery = $request->getOrder()->getDelivery())
      $order->setDelivery(\argilla\order\factory\YandexMarketFactory::createDelivery($delivery));

    if($buyer && $delivery)
      $order->getStatus()->setStatusExport(\argilla\order\domains\Status::EXPORT_STATUS_WAITING);

    $repository->updateOrder($order);
    return true;
  }

  public function actionWrongToken()
  {
    $token = Yii::app()->getRequest()->getParam('auth-token');
    if($token !== $this->token)
    {
      header("HTTP/1.0 403 Forbidden");
      Yii::app()->end();
    }
  }
}