<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class MinishopRemainderList
{
  protected $remainders;

  /**
   * @var ProductOffer[]
   */
  protected $offers;

  /**
   * @var Warehouse[]
   */
  protected $warehouses;

  /**
   * MinishopRemainderList constructor.
   *
   * @param ProductOffer[] $offers
   */
  public function __construct(array $offers)
  {
    $this->offers = $offers;
    $list = Arr::getColumn($this->offers, 'sync_id');

    $resultRemainders = Yii::app()->db->createCommand()
      ->select('warehouse.name, remainder.amount, remainder.offer_sync_id, remainder.warehouse_sync_id')
      ->from('{{remainder}} AS remainder')
      ->leftJoin('{{warehouse}} AS warehouse', 'warehouse.sync_id = remainder.warehouse_sync_id')
      ->where(['in', 'offer_sync_id', $list])
      ->queryAll();

    $warehouses = Arr::map($resultRemainders, 'warehouse_sync_id', 'name');

    $remainders = Arr::map($resultRemainders, 'offer_sync_id', 'amount', 'warehouse_sync_id');

    //Функция суммирующая остатки по складу
    $mergeRemainders = function($offers, $total = []) {
      foreach($offers as $offer => $amount)
      {
        $total[$offer] = isset($total[$offer]) ? (int)$total[$offer] + (int)$amount : $amount;
      }
      return $total;
    };

    //Получаем остатки по складам MS и SP и отображаем их как один главный склад
    $ms = $remainders[SportivHelper::WAREHOUSE_SYNC_ID_MAIN_MS];
    $sp = $remainders[SportivHelper::WAREHOUSE_SYNC_ID_MAIN_SP];
    unset($remainders[SportivHelper::WAREHOUSE_SYNC_ID_MAIN_MS], $remainders[SportivHelper::WAREHOUSE_SYNC_ID_MAIN_SP] );
    $this->remainders['Главный'] = $mergeRemainders($ms, $mergeRemainders($sp));

    //Заполняем оставшиеся склады
    foreach($remainders as $warehouse => $offers)
    {
      if(!isset($warehouses[$warehouse]))
        continue;
      $warehouseName = $warehouses[$warehouse];
      $this->remainders[$warehouseName] = $offers;
    }

    //Подменяем количество
    foreach($this->remainders as $warehouse => &$offers)
    {
      array_walk($offers, function(&$amount) {
        $amount = (int)$amount > 3 ? 'Много' : (int)$amount;
      });
    }
  }

  public function isEmpty()
  {
    return empty($this->remainders);
  }

  public function getOffers()
  {
    return $this->offers;
  }

  public function getRemainders()
  {
    return $this->remainders;
  }
}