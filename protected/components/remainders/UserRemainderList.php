<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class UserRemainderList extends RemainderList
{
  const INTERNET_SHOP = 'internetShop';

  public $defaultEmptyAmount = 0;

  /**
   * @return Warehouse[]
   */
  public function getWarehouses()
  {
    $warehouses = array(
      new Warehouse(
        self::INTERNET_SHOP,
        'Интернет-магазин',
        'Интернет-магазин',
        1
      )
    );

    foreach(parent::getWarehouses() as $warehouse)
    {
      if( $warehouse->isShowOnUserTable() )
        $warehouses[] = $warehouse;
    }

    return $warehouses;
  }

  public function getAmount(Warehouse $warehouse, $offer)
  {
    $amount = parent::getAmount($warehouse, $offer);

    if( $warehouse->getId() !== self::INTERNET_SHOP )
    {
      return $amount;
    }

    foreach(parent::getWarehouses() as $realWarehouse)
    {
      $amount += parent::getAmount($realWarehouse, $offer);
    }

    return $amount;
  }

  public function isAvailable(Warehouse $warehouse, $offer)
  {
    return $this->getAmount( $warehouse, $offer) > 0;
  }
}