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
   * @var DaoWarehouse
   */
  protected $dao;

  protected $warehousesList = array();

  /**
   * @var RemainderList
   */
  protected $remainderList;

  protected $remaindersCache;

  /**
   * Поле савязи торгового предложения с таблицей остатков (например: offer->sync_id => remainder->offer_sync_id)
   * @var
   */
  protected $offerIdField;

  public function __construct()
  {
    $this->dao = new DaoWarehouse();
    $this->remainderList = new RemainderList();
    $this->warehousesList = $this->setWarehouses();
    $this->offerIdField = \argilla\modules\remainder\RemainderConfig::getInstance()->offerIdField;
  }

  /**
   * @return argilla\modules\remainder\models\Warehouse[]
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

    $this->fillRemainderList($remainderList, $offers, $refresh, true);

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

  protected function fillRemainderList(RemainderList $remainderList, $offers, $refresh, $onlyAvailable = false)
  {
    $remaindersGroup = $this->getRemainders($offers, $refresh);

    foreach($offers as $offer)
    {

      if( !($remainders = Arr::get($remaindersGroup, $offer->{$this->offerIdField})) )
        continue;

      $remainders = !Arr::isNested($remainders) ? [$remainders] : $remainders;

      foreach($remainders as $remainder)
      {
        if( $warehouse = Arr::get($this->warehousesList, $remainder['warehouse_sync_id']) )
        {
          if( $onlyAvailable && floatval($remainder['amount']) == 0 )
            continue;

          $remainderList->add(new Remainder($remainder['amount'], $offer, $warehouse));
        }
      }
    }
  }

  protected function getRemainders(array $offers, $refresh = false)
  {
    if( is_null($this->remaindersCache) || $refresh )
    {
      $criteria = new CDbCriteria();
      $criteria->addInCondition('offer_sync_id', array_keys(Arr::indexBy($offers, $this->offerIdField, Arr::ALWAYS_ARRAY_INDEX_TYPE)));
      $this->remaindersCache = $this->dao->getRemaindersByCriteria($criteria, true, 'offer_sync_id');
    }

    return $this->remaindersCache;
  }

  protected function setWarehouses()
  {
    $warehousesList = array();
    foreach(\argilla\modules\remainder\models\Warehouse::model()->findAll() as $warehouse)
    {
/*      $warehouse = new Warehouse(
        $warehouseData['sync_id'],
        $warehouseData['name'],
        $warehouseData['name_site'],
        $warehouseData['show_for_user']
      );*/
      $warehousesList[$warehouse->sync_id] = $warehouse;
    }

    return $warehousesList;
  }
}