<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\onTime;

use argilla\ext\onTime\api\Delivery;
use argilla\ext\onTime\api\OnTimeApi;

use argilla\ext\onTime\api\Repository;
use Exception;

class DeliveryService
{
  const TARIFF_MOSCOW = 1; // Не срочно

  const MOSCOW_FIAS = '0c5b2444-70a0-4932-980c-b4dc0d3f02b5';

  const DELIVERY_TYPE_COURIER = 'courier';

  const DELIVERY_TYPE_TO_PICK_POINT = 'to_pick_point';

  /**
   * @var OnTimeApi
   */
  private $api;

  private $pickPointList;

  public function __construct()
  {
    $config = OnTimeConfig::loadFromFile();
    $this->api = new OnTimeApi($config);
  }

  public function isA107($fiasCode)
  {
    if( $fiasCode == self::MOSCOW_FIAS )
      return true;

    //todo: Может сократиь запрос, указав реаллные данные из заказа (за счет кэша)?
    $parcel = new Parcel();
    $parcel->setHeight(10);
    $parcel->setLength(10);
    $parcel->setWidth(10);
    $parcel->setWeight(1);
    $parcel->setDeclaredPrice(200);
    $parcel->setCashOnDelivery(0);

    if( !($deliveryAll = $this->createDeliveryList($fiasCode, [$parcel])->getAll()) )
      return null;

     return reset($deliveryAll)->getDeliveryType()->isToA107();
  }

  /**
   * @param string $fiasCode
   * @param Parcel[] $parcels
   * @param $deliveryType
   *
   * @return Delivery;
   * @throws ParcelsNotValidException
   * @throws Exception
   */
  public function getDelivery(string $fiasCode, array $parcels, $deliveryType)
  {
    $this->checkDeliveryType($deliveryType);
    $deliveryList = $this->createDeliveryList($fiasCode, $parcels);

    if( $deliveryType == self::DELIVERY_TYPE_COURIER )
    {
      $cheapestDelivery = $deliveryList->getCheapestFromTariffList($deliveryList->getAllCourier());
    }
    else if( $deliveryType == self::DELIVERY_TYPE_TO_PICK_POINT )
    {
      $cheapestDelivery = $deliveryList->getCheapestFromTariffList($deliveryList->getAllToPickPoint());
    }

    if( $cheapestDelivery )
    {
      $this->setMoscowDeliveryPeriod($cheapestDelivery);
      return $cheapestDelivery;
    }

    throw new Exception('Не удалсь определить доставку');
  }

  public function getPickPointList($fias)
  {
    if( !isset($this->pickPointList[$fias]) )
    {
      $repository = new Repository();
      if( !($city = $repository->getCityByFias($fias)) )
        return [];

      if( !($pickPoints = $repository->getAllPickPointByCityCode($city['city_code'])) )
        return [];

      $this->pickPointList[$fias] = \Arr::indexBy($pickPoints, 'code');
    }

    return $this->pickPointList[$fias];
  }

  protected function setMoscowDeliveryPeriod(Delivery $delivery)
  {
    if( $delivery->getTariffId() == self::TARIFF_MOSCOW )
    {
      if( empty($delivery->getDeliveryPeriodMin()) )
        $delivery->setDeliveryPeriodMin(1);

      if( empty($delivery->getDeliveryPeriodMax()) )
        $delivery->setDeliveryPeriodMax(2);
    }
  }

  /**
   * @param Parcel[] $parcels
   *
   * @throws ParcelsNotValidException
   */
  private function validateParcels(array $parcels)
  {
    foreach($parcels as $parcel)
    {
      $parcel->validate();
    }
  }

  /**
   * @param Parcel[] $parcels
   *
   * @return Parcel
   */
  private function mergeParcels(array $parcels)
  {
    $commonParcel = new Parcel();

    $maxHeight = 0;
    $maxLength = 0;
    $maxWidth = 0;

    foreach($parcels as $parcel)
    {
      $maxHeight = max($maxHeight, $parcel->getHeight());
      $maxLength = max($maxLength, $parcel->getLength());
      $maxWidth = max($maxWidth, $parcel->getWidth());
    }

    $max = [
      'Height' => $maxHeight,
      'Length' => $maxLength,
      'Width' => $maxWidth
    ];

    asort($max);
    $attrForSum = key($max);
    unset($max[$attrForSum]);

    foreach($max as $attr => $value)
    {
      $commonParcel->{'set'.$attr}($value);
    }

    foreach($parcels as $parcel)
    {
      $commonParcel->setWeight($commonParcel->getWeight() + $parcel->getWeight());
      $commonParcel->{'set'.$attrForSum}($commonParcel->{'get'.$attrForSum}() + $parcel->{'get'.$attrForSum}());
      $commonParcel->setDeclaredPrice($commonParcel->getDeclaredPrice() + $parcel->getDeclaredPrice());
      $commonParcel->setCashOnDelivery($commonParcel->getCashOnDelivery() + $parcel->getCashOnDelivery());
    }

    return $commonParcel;
  }

  /**
   * @param $deliveryType
   *
   * @throws Exception
   */
  private function checkDeliveryType($deliveryType)
  {
    if( !in_array($deliveryType, [self::DELIVERY_TYPE_COURIER, self::DELIVERY_TYPE_TO_PICK_POINT]) )
      throw new Exception('Не известный тип доставки');
  }

  private function createDeliveryList(string $fiasCode, array $parcels)
  {
    $this->validateParcels($parcels);

    $commonParcel = $this->mergeParcels($parcels);
    $deliveryList = $this->api->getDeliveryList($fiasCode, $commonParcel);

    return $deliveryList;
  }
}