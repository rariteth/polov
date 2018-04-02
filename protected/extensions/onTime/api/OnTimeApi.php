<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\onTime\api;

use argilla\ext\onTime\OnTimeConfig;
use argilla\ext\onTime\Parcel;

class OnTimeApi
{
  /**
   * @var OnTimeConfig
   */
  private $client;


  public function __construct(OnTimeConfig $config)
  {
    $this->client = new OnTimeClient();
    $this->client->setConfig($config);
  }

  /**
   * @param string $fiasCode
   * @param Parcel $parcel
   *
   * @return DeliveryList
   * @throws \CException
   */
  public function getDeliveryList(string $fiasCode, Parcel $parcel)
  {
    $result = $this->client->calcDeliveryByFias(
      $fiasCode,
      $parcel->getWeight(),
      $parcel->getWidth(),
      $parcel->getHeight(),
      $parcel->getLength(),
      $parcel->getDeclaredPrice(),
      $parcel->getCashOnDelivery()
    );

    return DeliveryList::createFromStd($result);
  }
}