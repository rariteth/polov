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

class DeliveryService
{
  const TARIFF_WAREHOUSE_TO_WAREHOUSE = 136; // склад - склад

  const TARIFF_MOSCOW = 1; // Не срочно
  /**
   * @var OnTimeApi
   */
  private $api;

  public function __construct()
  {
    $config = new OnTimeConfig('Onwer54449', 'C50403E9-17D3-4A7D-89D2-1BDF9F0AB5AA');
    $this->api = new OnTimeApi($config);
  }

  /**
   * @param string $fiasCode
   * @param array $parcels
   *
   * @return DeliveryInformation
   */
  public function getDeliveryInformation(string $fiasCode, array $parcels)
  {
    $deliveryInformation = new DeliveryInformation();

    try
    {
      $delivery = $this->getDelivery($fiasCode, $parcels);
      $deliveryInformation->setDeliveryPrice($delivery->getTotalCost());
      $deliveryInformation->setDeliveryMinPeriod($delivery->getDeliveryPeriodMin());
      $deliveryInformation->setDeliveryMaxPeriod($delivery->getDeliveryPeriodMax());
      $deliveryInformation->setValid(true);
    }
    catch(\Exception $exception)
    {
      $deliveryInformation->setValid(false);
    }

    return $deliveryInformation;
  }

  /**
   * @param string $fiasCode
   * @param Parcel[] $parcels
   *
   * @return Delivery;
   * @throws ParcelsNotValidException
   * @throws \CException
   * @throws \Exception
   */
  private function getDelivery(string $fiasCode, array $parcels)
  {
    $this->validateParcels($parcels);

    $commonParcel = $this->mergeParcels($parcels);
    $deliveryList = $this->api->getDeliveryList($fiasCode, $commonParcel);

    if( $cheapestDelivery = $deliveryList->getCheapestTariff() )
    {
      $this->setMoscowDeliveryPeriod($cheapestDelivery);
      return $cheapestDelivery;
    }

    throw new \Exception('Не удалсь определить доставку');
    /*if( !($list = $deliveryList->getAllWithTariffId(self::TARIFF_WAREHOUSE_TO_WAREHOUSE)) )
    {
      if( !($list = $deliveryList->getAllWithTariffId(self::TARIFF_MOSCOW)) )
        throw new \Exception();
    }

    return reset($list);*/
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
}