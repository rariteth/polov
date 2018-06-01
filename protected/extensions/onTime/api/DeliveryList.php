<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\onTime\api;

use stdClass;

class DeliveryList
{
  /**
   * @var Delivery[]
   */
  private $list = [];

  /**
   * @param stdClass $std
   *
   * @return static
   */
  static function createFromStd(stdClass $std)
  {
    $instance = new static();
    $items = [];

    if( !isset($std->DCResult->DCR) )
      return $instance;

    $list = is_array($std->DCResult->DCR) ? $std->DCResult->DCR : [$std->DCResult->DCR];
    foreach($list as $item)
    {
      $items[] = Delivery::createFromStd($item);
    }
    $instance->setItems($items);

    return $instance;
  }

  public function setItems(array $items)
  {
    $this->list = $items;
  }

  /**
   * @return Delivery[]
   */
  public function getAll()
  {
    return $this->list;
  }

  /**
   * @param $tariffId
   *
   * @return Delivery[]
   */
  public function getAllWithTariffId($tariffId)
  {
    $filteredList = [];
    foreach($this->list as $item)
    {
      if( $tariffId == $item->getTariffId() )
        $filteredList[] = $item;
    }

    return $filteredList;
  }

  /**
   * @return Delivery
   */
  public function getCheapestTariff()
  {
    return $this->getCheapestFromTariffList($this->list);
  }

  /**
   * @param  Delivery[] $list
   *
   * @return Delivery
   */
  public function getCheapestFromTariffList($list)
  {
    if( empty($list) )
      return null;

    $sortedList = [];
    foreach($list as $key => $item)
    {
      $sortedList[$key] = $item->getTotalCost();
    }

    asort($sortedList);
    reset($sortedList);
    $cheapestKey = key($sortedList);

    return $list[$cheapestKey];
  }

  /**
   * @return Delivery[]
   */
  public function getAllCourier()
  {
    return $this->filterByName($this->getAll(), ['склад-дверь', 'Не срочно']);
  }

  /**
   * @return Delivery[]
   */
  public function getAllToPickPoint()
  {
    return $this->filterByName($this->getAll(), ['склад-склад', 'ПВЗ']);
  }

  /**
   * @param Delivery[] $list
   * @param $name
   *
   * @return Delivery[]
   */
  private function filterByName($list, $name)
  {
    $nameList = is_array($name) ? $name : [$name];

    $filteredList = [];
    foreach($list as $item)
    {
      foreach($nameList as $name)
      {
        if( strpos(mb_strtolower($item->getTariffName()), mb_strtolower($name)) !== false )
          $filteredList[] = $item;
      }
    }

    return $filteredList;
  }
}