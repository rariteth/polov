<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 * @link http://www.retailcrm.ru/docs/%D0%A0%D0%B0%D0%B7%D1%80%D0%B0%D0%B1%D0%BE%D1%82%D1%87%D0%B8%D0%BA%D0%B8/%D0%A1%D0%BF%D1%80%D0%B0%D0%B2%D0%BE%D1%87%D0%BD%D0%B8%D0%BA%D0%9C%D0%B5%D1%82%D0%BE%D0%B4%D0%BE%D0%B2APIV3
 */

namespace argilla\ext\retailCrm\components\api;

use argilla\ext\retailCrm\components\RetailCrmHelper;
use argilla\order\entity\Order;
use argilla\order\entity\Delivery;
use argilla\order\entity\Product;
use argilla\order\entity\Payment;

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
    $data['externalId'] = $order->getId();
    $data['call'] = false;
    $data['contragentType'] = 'individual';
    $data['orderMethod'] = $this->getOrderMethod($order);
    $data['createdAt'] = $order->getCreatedAt()->format('Y-m-d H:i:s');
    $data['status'] = 'new';
    $data['number'] = $this->createOrderNumberById($order->getId());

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

      $data['shipmentStore'] = $order->getDelivery()->getPickpointId();
    }

    if( !$order->getPayment()->isEmpty() )
    {
      if( $paymentCode = $this->getPaymentType($order->getPayment()) )
      {
        $payment = [
          'type' => $paymentCode,
          //'externalId' => $order->getPayment()->getId(),
          'comment' => $order->getPayment()->getComment()
        ];
        if( $order->getPayment()->getStatus() )
          $payment['status'] = $this->getPaymentStatus($order->getPayment());

        $data['payments'] = [$payment];
      }
    }

    if( $roistatId = $order->getCustomField('roistat') )
      $data['customFields']['roistat'] = $roistatId;

    $data['items'] = $this->getProductsData($order->getProducts());

    return $data;
  }

  public function getPaymentType(Payment $payment)
  {
    $paymentCodeList = [
      //Payment::TYPE_CASH => 'cash',
      Payment::NON_CASH => 'shop-payment',
      Payment::TYPE_ECASH => 'e-money',
      Payment::TYPE_CARD => 'bank-card',
      Payment::BUY_ON_CREDIT => 'credit',
    ];

    return Arr::get($paymentCodeList, $payment->getTypeId());
  }

  public function getPaymentStatus(Payment $payment)
  {
    $retailStatuses = [
      Payment::STATUS_NO_PAID => 'not-paid',
      Payment::STATUS_HOLD => 'hold',
      Payment::STATUS_PAID => 'paid',
      Payment::STATUS_ERROR => 'fail',
      Payment::STATUS_REFUND => 'not-paid' // to-do: поменять на статус возврате после дбавление его в retailCrm
    ];

    return Arr::get($retailStatuses, $payment->getStatus());
  }

  public function getPaymentData(Payment $payment)
  {
    $paymentData = [
      'amount' => $payment->getAmount(),
      'type' => $this->getPaymentType($payment),
      'status' => $this->getPaymentStatus($payment),
      //'externalId' => $payment->getId(),
      'order' => [
        'number' => $this->createOrderNumberById($payment->getOrderId()),
        //'externalId' => $payment->getOrderId(),
      ],
    ];

    if( $payment->getPaidAt() )
      $paymentData['paidAt'] = $payment->getPaidAt()->format('Y-m-d H:i:s');

    if( $payment->getComment() )
      $paymentData['comment'] = $payment->getComment();

    return $paymentData;
  }

  public function createOrderNumberById($orderId)
  {
    return $this->idPrefix.$this->orderPrefix.$orderId;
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
      if( $product->getType() == 'ProductOffer')
        $externalId = RetailCrmHelper::getInstance()->createOfferId($product->getOwnerId());
      else
        $externalId = RetailCrmHelper::getInstance()->createProductId($product->getOwnerId());

      $productData[$index]['offer'] = [
        'externalId' => $externalId
        //'xmlId' => $product->getGuid()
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
    //if( $articul = $product->getArticul() )
    if( $articul = $product->getOwnerId() )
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

    if( !empty($product->getProductId()) )
    {
      $parameters['productId'] = [
        'code' => 'productId',
        'name' => 'Id товара',
        'value' => $product->getProductId()
      ];
    }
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

  private function getOrderMethod(Order $order)
  {
    $orderMethods = [
      Order::TYPE_BASKET => 'shopping-cart',
      Order::TYPE_FAST => 'one-click',
      Order::TYPE_REQUEST => 'request',
    ];

    return Arr::get($orderMethods, $order->getType(), $order->getType());
  }
}