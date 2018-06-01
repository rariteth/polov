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

  private $repository;

  private $deliverListCache;

  public function __construct(OnTimeConfig $config)
  {
    $this->client = new OnTimeClient();
    $this->client->setConfig($config);
    $this->repository = new Repository();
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
    $key = md5(serialize($parcel).$fiasCode);

    if( !isset($this->deliverListCache[$key]) )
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

      $this->deliverListCache[$key] = DeliveryList::createFromStd($result);
    }

    return $this->deliverListCache[$key];
  }

  /**
   * @throws \Exception
   */
  public function refreshCityList()
  {
    $this->repository->updateCityList($this->client->getCityList());
  }

  /**
   * @throws \Exception
   */
  public function refreshPickPointList()
  {
    $this->repository->updatePickPointList($this->client->getPickPointList());
  }
}