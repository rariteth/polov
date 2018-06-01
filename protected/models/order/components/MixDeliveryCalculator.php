<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

use argilla\deliveryCalculator\interfaces\IOrderDeliveryCalculator;
use argilla\ext\onTime\DeliveryService;

class MixDeliveryCalculator implements IOrderDeliveryCalculator
{
  /**
   * @var DeliveryService
   */
  private $deliveryService;

  public function __construct($deliveryService)
  {
    $this->deliveryService = $deliveryService;
  }

  /**
   * @param \argilla\order\interfaces\IOrder $order
   *
   * @return void
   */
  public function calculateDelivery(\argilla\order\interfaces\IOrder $order)
  {
    $parcel = GitinvestHelper::createParcelListByOrder($order);
    $deliveryCalculator = new argilla\deliveryCalculator\domains\OrderDeliveryCalculator();
    $deliveryCalculator->calculateDelivery($order);

    $this->applyOnTimeRules($order->getDelivery(), $this->getCurrentFias(), $parcel, $order);
  }

  /**
   * @param \argilla\order\interfaces\IOrder $order
   *
   * @return \argilla\deliveryCalculator\domains\DeliveryRule[]
   */
  public function getCalculatedDeliveryList(\argilla\order\interfaces\IOrder $order)
  {
    $parcel = GitinvestHelper::createParcelListByOrder($order);
    $deliveryCalculator = new argilla\deliveryCalculator\domains\OrderDeliveryCalculator();
    $deliveryList = $deliveryCalculator->getCalculatedDeliveryList($order);

    foreach($deliveryList as $deliveryRule)
    {
      $this->applyOnTimeRules($deliveryRule, $this->getCurrentFias(), $parcel);
      $deliveryRule->setCustomField('info', GitinvestHelper::createDeliveryInfo($deliveryRule));
    }

    return $deliveryList;
  }

  /**
   * @param $product ID продукта
   * @param $partition ID раздела
   * @param $price Цена товара
   * @param int $type Тип доставки
   *
   * @return string
   */
  public function calculateDeliveryByProduct(Product $product, $type)
  {
    $productDeliveryCalculator = new \argilla\deliveryCalculator\domains\ProductDeliveryCalculator();
    $delivery = $productDeliveryCalculator->calculateDelivery($product, $type);
    $parcel = GitinvestHelper::createParcelList([$product]);

    $this->applyOnTimeRules($delivery, $this->getCurrentFias(), $parcel);

    return $delivery;
  }

  /**
   * @param \argilla\order\interfaces\IDelivery $delivery
   * @param $fias
   * @param $parcel
   * @param null $order
   *
   * @return null
   */
  private function applyOnTimeRules($delivery, $fias, $parcel, $order = null)
  {
    if( !is_null($order) )
      $this->setDefaultDeliveryCode($order);

    if( !in_array($delivery->getTypeId(), [OrderDeliveryType::DELIVERY_COURIER, OrderDeliveryType::DELIVERY_TO_PICK_POINT]) )
      return;

    try
    {
      $deliveryType = $delivery->getTypeId() == OrderDeliveryType::DELIVERY_COURIER ? DeliveryService::DELIVERY_TYPE_COURIER : DeliveryService::DELIVERY_TYPE_TO_PICK_POINT;
      $onTimeDelivery = $this->deliveryService->getDelivery($fias, $parcel, $deliveryType);
    }
    catch(Exception $e)
    {
      $delivery->noValid();

      return null;
    }

    if( $onTimeDelivery->getDeliveryType()->isToA107() )
    {
      /* $delivery->setMinPeriod(1);
      $delivery->setMaxPeriod(2);*/
      $delivery->valid();

      if( $delivery instanceof \argilla\deliveryCalculator\domains\DeliveryRule )
      {
        $delivery->setCustomField('isToA107', 1);
      }
    }
    else
    {
      $delivery->setPrice($onTimeDelivery->getTotalCost());
      $delivery->setMinPeriod($onTimeDelivery->getDeliveryPeriodMin());
      $delivery->setMaxPeriod($onTimeDelivery->getDeliveryPeriodMax());
      $delivery->valid();
    }

    if( !is_null($order) )
      $this->setOrderCustomFields($order, $onTimeDelivery, $fias);
  }

  private function setOrderCustomFields(\argilla\order\interfaces\IOrder $order, \argilla\ext\onTime\api\Delivery $onTimeDelivery, $fias)
  {
    $period = [];

    if( $onTimeDelivery->getDeliveryPeriodMin() )
      $period[] = $onTimeDelivery->getDeliveryPeriodMin();

    if( $onTimeDelivery->getDeliveryPeriodMax() )
      $period[] = $onTimeDelivery->getDeliveryPeriodMax();

    $order->setCustomField('deliveryPeriod', implode('-', $period));
    $order->setCustomField('onTimeDeliveryPrice', $onTimeDelivery->getTotalCost());
    $this->autoDetectDeliveryCode($order, $onTimeDelivery, $fias);
  }

  private function autoDetectDeliveryCode(\argilla\order\interfaces\IOrder $order, \argilla\ext\onTime\api\Delivery $onTimeDelivery, $fias)
  {
    // Москва и МО
    if( $onTimeDelivery->getDeliveryType()->isToA107() )
    {
      // Москва
      if( $fias == Yii::app()->location->defaultLocationId )
      {
        if( $order->getDelivery()->getTypeId() == OrderDeliveryType::DELIVERY_COURIER )
        {
          $order->setCustomField('retailCrmDeliveryCode', 'courier-moscow-ontime'); // Доставка курьером по Москве (Онтайм)

          return;
        }
      }
      else // МО
      {
        if( $order->getDelivery()->getTypeId() == OrderDeliveryType::DELIVERY_COURIER )
        {
          $order->setCustomField('retailCrmDeliveryCode', 'courier-mo-ontime'); // Доставка курьером по Московской области до А107 (Онтайм)
        }
      }

      if( $order->getDelivery()->getTypeId() == OrderDeliveryType::DELIVERY_TO_PICK_POINT )
      {
        $order->setCustomField('retailCrmDeliveryCode', 'courier-moscow-and-mo-ontime'); // Доставка по Москве и Московской области до А107 до ПВЗ (Онтайм)
      }
    }
    else // Регирны
    {
      if( $order->getDelivery()->getTypeId() == OrderDeliveryType::DELIVERY_COURIER )
      {
        $order->setCustomField('retailCrmDeliveryCode', 'courier-ru-door'); // Доставка в регионы курьером до двери (Онтайм)
      }
      else if( $order->getDelivery()->getTypeId() == OrderDeliveryType::DELIVERY_TO_PICK_POINT )
      {
        $order->setCustomField('retailCrmDeliveryCode', 'courier-ru-point'); //  Доставка в регионы до ПВЗ (Онтайм)
      }
    }
  }

  private function setDefaultDeliveryCode(\argilla\order\interfaces\IOrder $order)
  {
    $order->setCustomField('retailCrmDeliveryCode', 'self-delivery-krekshino'); // Самовывоз склад Крекшино
  }

  private function getCurrentFias()
  {
    return Yii::app()->location->getCurrentLocation()->getId();
  }
}