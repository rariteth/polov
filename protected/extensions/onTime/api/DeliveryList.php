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

  public function getCheapestTariff()
  {
    if( empty($this->list) )
      return null;

    $list = [];
    foreach($this->list as $key => $item)
    {
      $list[$key] = $item->getTotalCost();
    }

    asort($list);
    reset($list);
    $cheapestKey = key($list);

    return $this->list[$cheapestKey];
  }
}