<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class RemainderManager
{
  /**
   * @var DaoWarehousesBehaviors
   */
  protected $dao;

  protected $warehousesList = array();

  /**
   * @var RemainderList
   */
  protected $remainderList;

  public function __construct()
  {
    $this->dao = new DaoWarehousesBehaviors();
    $this->dao->init();

    $this->remainderList = new RemainderList();
    $this->warehousesList = $this->getWarehouses();
  }

  protected function getWarehouses()
  {
    $warehousesList = array();
    foreach($this->dao->getWarehousesByAttributes(array()) as $warehouseData)
    {
      $warehouse = new Warehouse($warehouseData['sync_id'], $warehouseData['name']);
      $warehousesList[$warehouse->getId()] = $warehouse;
    }

    return $warehousesList;
  }

  /**
   * @param ProductOffer[] $offers
   *
   * @return RemainderList
   */
  public function createByOffers(array $offers)
  {
    $remaindersGroup = $this->getRemainders($offers);
    $remainderList = new RemainderList();

    foreach($offers as $offer)
    {
      if( !($remainders = Arr::get($remaindersGroup, $offer->sync_id)) )
        continue;

      foreach($remainders as $remainder)
      {
        $remainderList->add(new Remainder($remainder['amount'], $offer, $this->warehousesList[$remainder['warehouse_sync_id']]));
      }

    }

    return $remainderList;
  }

  protected function getRemainders(array $offers)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('offer_sync_id', array_keys(Arr::indexBy($offers, 'sync_id', Arr::ALWAYS_ARRAY_INDEX_TYPE)));

    return $this->dao->getRemaindersByCriteria($criteria, true, 'offer_sync_id');
  }
}