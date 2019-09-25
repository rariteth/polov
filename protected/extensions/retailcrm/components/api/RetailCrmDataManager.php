<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 * @link http://www.retailcrm.ru/docs/%D0%A0%D0%B0%D0%B7%D1%80%D0%B0%D0%B1%D0%BE%D1%82%D1%87%D0%B8%D0%BA%D0%B8/%D0%A1%D0%BF%D1%80%D0%B0%D0%B2%D0%BE%D1%87%D0%BD%D0%B8%D0%BA%D0%9C%D0%B5%D1%82%D0%BE%D0%B4%D0%BE%D0%B2APIV3
 */
namespace argilla\ext\retailCrm\components\api;

use argilla\order\domains\Order;
use argilla\order\domains\Delivery;
use argilla\order\domains\Product;
use argilla\order\domains\Payment;

use Yii, ViewHelper, Callback, Arr;

Yii::import('frontend.share.helpers.Arr');
Yii::import('frontend.share.helpers.ViewHelper');

class RetailCrmDataManager
{
  public $orderPrefix = 'order-';

  public $callbackPrefix = 'call-';

  /**
   * @var string $idPrefix
   */
  public $idPrefix;

  public function getCallbackData(Callback $callback)
  {
    $data = [];
    $data['call'] = true;
    $data['contragentType'] = 'individual';
    $data['orderMethod'] = 'callback';
    $data['status'] = 'new';
    $data['number'] = $this->idPrefix.$this->callbackPrefix.$callback->id;
    $data['firstName'] = (!empty($callback->name) ? $callback->name : 'Имя не указанно');
    $data['phone'] = (!empty($callback->phone)) ? ViewHelper::getClearPhone($callback->phone) : '';
    $data['email'] = (!empty($callback->email) ? $callback->email : '');
    $data['customerComment'] = (!empty($callback->time) ? 'Просьба перезвонить в '.$callback->time.'.' : '').' '.$callback->content;
    $data['items'] = [];

    if( $roistatCookie = Yii::app()->request->cookies['roistat_visit'] )
    {
      $data['customFields']['roistat'] = $roistatCookie->value;
    }

    return $data;
  }

  /**
   * @param Order $order
   *
   * @return array
   */
  public function getOrderData(Order $order)
  {
    $data = [];
    $data['call'] = false;
    $data['contragentType'] = 'individual';
    $data['orderMethod'] = $this->getOrderMethod($order);
    $data['createdAt'] = $order->getCreatedAt()->format('Y-m-d H:i:s');
    $data['status'] = 'new';
    $data['number'] = $this->idPrefix.$this->orderPrefix.$order->getId();

    $data['firstName'] = !empty($order->getBuyer()->getName()) ? $order->getBuyer()->getName() : 'Имя не указанно';
    $data['phone'] = ViewHelper::getClearPhone($order->getBuyer()->getPhone());
    $data['email'] = $order->getBuyer()->getEmail();
    $data['customerComment'] = $order->getComment();

    if( !$order->getDelivery()->isEmpty() )
    {
      $code = $order->getCustomField('retailCrmDeliveryCode') ? $order->getCustomField('retailCrmDeliveryCode') : $this->getDeliveryCode($order);
      $data['delivery']['code'] = $code;
      //$data['delivery']['address']['city'] = $order->getDelivery()->getAddress();
      $data['delivery']['address']['text'] = $order->getDelivery()->getAddress();
      $data['delivery']['cost'] = $order->getDelivery()->getPrice();

      if( $distanceFromMKAD = $order->getDelivery()->getDistance() )
        $data['customFields']['distance_from_mkad'] = $distanceFromMKAD;

      if( $deliveryPeriod = $order->getCustomField('deliveryPeriod') )
        $data['customFields']['delivery_period'] = $deliveryPeriod;

      if( $onTimeDeliveryPrice = $order->getCustomField('onTimeDeliveryPrice') )
        $data['delivery']['netCost'] = $onTimeDeliveryPrice;
    }

    if( !$order->getPayment()->isEmpty() )
    {
      $data['payments'] = [];
      $data['payments'][] = [
        'externalId' => $order->getPayment()->getId(),
        'type' => $this->getPaymentCode($order),
      ];
    }

    if( $roistatId = $order->getCustomField('roistat') )
      $data['customFields']['roistat'] = $roistatId;

    $data['items'] = $this->getProductsData($order->getProducts());

    return $data;
  }

  /**
   * @param Product [] $products
   *
   * @return array
   */
  protected function getProductsData(array $products)
  {
    $productData = [];

    $index = 0;
    foreach($products as $product)
    {
      $productData[$index]['id'] = $product->getId();
      $productData[$index]['offer'] = [
        //'id' => $product->getOwnerId(),
        'xmlId' => $product->getGuid(),
        'externalId' => $product->getOwnerId()
      ];
      $productData[$index]['initialPrice'] = round($product->getPrice());
      $productData[$index]['discountManualAmount'] = $product->getDiscount();
      $productData[$index]['quantity'] = $product->getCount();
      $productData[$index]['productName'] = $product->getName();
      $productData[$index]['properties'] = [];
      $this->setParameters($productData[$index]['properties'], $product);
      $this->setOptions($productData, $index, $product);

      $index++;
    }

    return $productData;
  }

  /**
   * @param array $parameters
   * @param Product $product
   */
  protected function setParameters(&$parameters, Product $product)
  {
    if( $articul = $product->getArticul() )
    {
      $parameters['article'] = [
        'code' => 'article',
        'name' => 'Артикул',
        'value' => $articul
      ];
    }

    foreach($product->items()->getItems() as $item)
    {
      $parameter['name'] = $item->getName();
      $parameter['value'] = $item->getValue();
      $parameter['code'] = $item->getType();

      $parameters[$parameter['code']] = $parameter;
    }

    $parameters['orderProductId'] = [
      'code' => 'orderProductId',
      'name' => 'Id в заказе',
      'value' => $product->getId()
    ];
  }

  /**
   * @param $productData
   * @param $index
   * @param Product $product
   */
  protected function setOptions(&$productData, &$index, $product)
  {
    foreach($product->items()->getItemsByType('ProductOption') as $item)
    {
      $index++;

      $productData[$index]['initialPrice'] = round($item->getPrice());
      $productData[$index]['quantity'] = $item->getAmount();
      $productData[$index]['productName'] = $item->getValue().' (Опция)';
    }
  }

  /**
   * @param Order $order
   *
   * @return string
   */
  private function getDeliveryCode(Order $order)
  {
    if( $order->getDelivery()->isEmpty() )
      return '';

    $deliverCodeList = [
      Delivery::TYPE_SELF => 'self-delivery-krekshino',
      Delivery::TYPE_MOSCOW => 'courier-moscow-ontime',
      \OrderDeliveryType::DELIVERY_MOSCOW_REGION => 'courier-mo-ontime',
      \OrderDeliveryType::DELIVERY_REGION => 'courier-ru-point'
    ];

    return Arr::get($deliverCodeList, $order->getDelivery()->getTypeId(), '');
  }

  private function getPaymentCode(Order $order)
  {
    if( $order->getPayment()->isEmpty() )
      return '';

    $paymentCodeList = [
      Payment::TYPE_CASH => 'cash',
      Payment::NON_CASH => 'bank-transfer',
      Payment::TYPE_ECASH => 'bank-card-site',
    ];

    return Arr::get($paymentCodeList, $order->getPayment()->getId(), '');
  }

  private function getOrderMethod(Order $order)
  {
    $orderMethods = [
      Order::TYPE_BASKET => 'shopping-cart',
      Order::TYPE_FAST => 'one-click',
    ];

    return Arr::get($orderMethods, $order->getType(), $order->getType());
  }
}