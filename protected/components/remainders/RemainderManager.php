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

  protected $remaindersCache;

  public function __construct()
  {
    $this->dao = new DaoWarehousesBehaviors();
    $this->dao->init();

    $this->remainderList = new RemainderList();
    $this->warehousesList = $this->setWarehouses();
  }

  /**
   * @return Warehouse[]
   */
  public function getWarehouses()
  {
    return $this->warehousesList;
  }

  /**
   * @param ProductOffer[] $offers
   * @param bool $refresh
   *
   * @return RemainderList
   */
  public function createRemainderListByOffers(array $offers, $refresh = false)
  {
    $remainderList = new RemainderList();

    $this->fillRemainderList($remainderList, $offers, $refresh);

    return $remainderList;
  }

  /**
   * @param array $offers
   * @param bool $refresh
   *
   * @return UserRemainderList
   */
  public function createUserRemainderListByOffers(array $offers, $refresh = false)
  {
    $remainderList = new UserRemainderList();

    $this->fillRemainderList($remainderList, $offers, $refresh);

    return $remainderList;
  }

  public function setRemindersForOffers(array $offers)
  {
    $this->getRemainders($offers);
  }

  protected function fillRemainderList(RemainderList $remainderList, $offers, $refresh)
  {
    $remaindersGroup = $this->getRemainders($offers, $refresh);

    foreach($offers as $offer)
    {
      if( !($remainders = Arr::get($remaindersGroup, $offer->sync_id)) )
        continue;

      foreach($remainders as $remainder)
      {
        $remainderList->add(new Remainder($remainder['amount'], $offer, $this->warehousesList[$remainder['warehouse_sync_id']]));
      }
    }
  }

  protected function getRemainders(array $offers, $refresh = false)
  {
    if( is_null($this->remaindersCache) || $refresh )
    {
      $criteria = new CDbCriteria();
      $criteria->addInCondition('offer_sync_id', array_keys(Arr::indexBy($offers, 'sync_id', Arr::ALWAYS_ARRAY_INDEX_TYPE)));
      $this->remaindersCache = $this->dao->getRemaindersByCriteria($criteria, true, 'offer_sync_id');
    }

    return $this->remaindersCache;
  }

  protected function setWarehouses()
  {
    $warehousesList = array();
    foreach($this->dao->getWarehousesByAttributes(array()) as $warehouseData)
    {
      $warehouse = new Warehouse(
        $warehouseData['sync_id'],
        $warehouseData['name'],
        $warehouseData['name_site'],
        $warehouseData['show_on_user_table']
      );
      $warehousesList[$warehouse->getId()] = $warehouse;
    }

    return $warehousesList;
  }
}