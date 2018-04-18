<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.helpers.*');
Yii::import('frontend.share.components.dao.*');
Yii::import('frontend.extensions.argillaImport.components.base.buffer.*');
Yii::import('backend.components.dumpStatus.ReminderIterator');
class OffersDumpManager
{
  /**
   * @var DaoWarehouse
   */
  protected $daoWarehouse;

  /**
   * @var DaoOffer
   */
  protected $daoOffer;

  /**
   * @var DaoProduct
   */
  protected $daoProduct;

  protected $remainderIterator;

  protected $disablesOffers = array();

  protected $availableOffers = array();
  protected $availableProduct = array();
  protected $notAvailableOffers = array();
  protected $notAvailableProduct = array();
  protected $offersWithEmptyProducts = array();

  public function __construct()
  {
    $this->init();
  }

  public function update()
  {
    $this->updateByCriteria(new CDbCriteria());
  }

  public function updateProduct()
  {
  }

  public function makeUpdateQuery($data, $table, $dumpValue)
  {
    if( empty($data) )
      return;

    $criteria = new CDbCriteria();

    SqlHelper::setFastInCondition($criteria, 'sync_id', $data, SqlHelper::STRING_TYPE);

    Yii::app()->db->schema->commandBuilder->createUpdateCommand($table, array('dump' => $dumpValue), $criteria)->execute();
  }

  protected function updateByCriteria(CDbCriteria $criteria)
  {
    //$this->clearGarbage();
    $this->setDisabledOffers();
    $this->setRemaindersData($criteria);
    $this->updateAvailable();
  }

  protected function setDisabledOffers()
  {
    $this->disablesOffers = $this->daoOffer->getOffersByAttributes(['visible' => 0], false, 'sync_id');
  }

  protected function process($item)
  {
    $offerId = Arr::get($item, 'offer_sync_id');
    $productId = Arr::get($item, 'product_sync_id');

    if( empty($productId) )
      $this->offersWithEmptyProducts[$offerId] = $offerId;

    if( $item['amount'] > 0 && !$this->isDisabledOffer($offerId) )
    {
      $this->setAvailableOffer($offerId);
      $this->setAvailableProduct($productId);
    }
    else
    {
      $this->setNotAvailableOffer($offerId);
      $this->setNotAvailableProduct($productId);
    }
  }

  protected function updateRecords($idList, $callback, $callbackParams = array(), $bufferSize = 500)
  {
    $buffer = new Buffer($bufferSize);
    $buffer->setOnFullEventHandler($callback, $callbackParams);

    foreach($idList as $id)
    {
      $buffer->add($id);
    }

    $buffer->raiseEventOnFull();
  }

  protected function setRemaindersData(CDbCriteria $criteria)
  {
    $remainderIterator = new ReminderIterator($criteria, DaoWarehouse::REMAINDER_TABLE, 1000);
    $remainderIterator->primaryKey = null;

    foreach($remainderIterator as $item)
    {
      $this->process($item);
    }
  }

  protected function updateAvailable()
  {
    $this->updateNoDataOffers();

    $this->updateAvailableProducts();

    if( !empty($this->availableOffers) )
      $this->updateRecords($this->availableOffers, array($this, 'makeUpdateQuery'), array('table' => DaoOffer::OFFER_TABLE, 'dumpValue' => 1));

    if( !empty($this->notAvailableOffers) )
      $this->updateRecords($this->notAvailableOffers, array($this, 'makeUpdateQuery'), array('table' => DaoOffer::OFFER_TABLE, 'dumpValue' => 0));

    //$this->updateStatusCallProducts();
  }

  protected function updateAvailableProducts()
  {
    if( !empty($this->notAvailableProduct) )
      $this->updateRecords($this->notAvailableProduct, array($this, 'makeUpdateQuery'), array('table' => DaoProduct::PRODUCT_TABLE, 'dumpValue' => 0));

    if( !empty($this->offersWithEmptyProducts) )
    {
      $productIdList = $this->getProductIdListByOffersSyncId();
      $this->updateAvailableProductsByIdList(array_unique($productIdList), 0);

      $availableProductIdList = array();
      foreach($productIdList as $offerSyncId => $productId)
      {
        if( isset($this->availableOffers[$offerSyncId]) )
          $availableProductIdList[$productId] = $productId;
      }

      $this->updateAvailableProductsByIdList($availableProductIdList, 1);
    }

    if( !empty($this->availableProduct) )
      $this->updateRecords($this->availableProduct, array($this, 'makeUpdateQuery'), array('table' => DaoProduct::PRODUCT_TABLE, 'dumpValue' => 1));
  }

  protected function getProductIdListByOffersSyncId()
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'product_id, sync_id';
    $criteria->distinct = true;
    SqlHelper::setFastInCondition($criteria, 'sync_id', $this->offersWithEmptyProducts, SqlHelper::STRING_TYPE);
    $command = Yii::app()->db->schema->commandBuilder->createFindCommand(DaoOffer::OFFER_TABLE, $criteria);

    return CHtml::listData($command->queryAll(), 'sync_id', 'product_id');
  }

  protected function updateAvailableProductsByIdList($productIdList, $available)
  {
    $criteria = new CDbCriteria();
    SqlHelper::setFastInCondition($criteria, 'id', $productIdList, SqlHelper::INT_TYPE);
    Yii::app()->db->commandBuilder->createUpdateCommand(DaoProduct::PRODUCT_TABLE, array('dump' => $available), $criteria)->execute();
  }

  protected function updateNoDataOffers()
  {
    $allOfferIsList = array_unique(array_merge($this->availableOffers, $this->notAvailableOffers));

    $criteria = new CDbCriteria();
    $criteria->addNotInCondition('sync_id', $allOfferIsList);
    $this->daoOffer->updateOfferByCriteria(['dump' => 0], $criteria);
  }

  protected function updateNoDataProducts()
  {
    $allProductIsList = array_unique(array_merge($this->availableProduct, $this->notAvailableProduct));

    $criteria = new CDbCriteria();
    $criteria->addNotInCondition('sync_id', $allProductIsList);
    $this->daoProduct->updateProductByCriteria(['dump' => 0], $criteria);
  }

  protected function updateStatusCallProducts()
  {
    $criteria = new CDbCriteria();
    $this->daoProduct->updateProductByCriteria(['dump' => 1], $criteria);
  }

  protected function isDisabledOffer($offerId)
  {
    return isset($this->disablesOffers[$offerId]);
  }

  protected function setAvailableOffer($offerId)
  {
    $this->availableOffers[$offerId] = $offerId;
    unset($this->notAvailableOffers[$offerId]);
  }

  protected function setAvailableProduct($productId)
  {
    $this->availableProduct[$productId] = $productId;
    unset($this->notAvailableProduct[$productId]);
  }

  protected function setNotAvailableOffer($offerId)
  {
    if( !isset($this->availableOffers[$offerId]) )
      $this->notAvailableOffers[$offerId] = $offerId;
  }

  protected function setNotAvailableProduct($productId)
  {
    if( !isset($this->availableProduct[$productId]) )
      $this->notAvailableProduct[$productId] = $productId;
  }

  /**
   * Удаляет остатки по не существующим торговым предложениям
   */
  protected function clearGarbage()
  {
    $findCriteria = new CDbCriteria();
    $findCriteria->select = 't.offer_sync_id';
    $findCriteria->join = 'LEFT OUTER JOIN '.DaoOffer::OFFER_TABLE.' AS o ON o.sync_id = t.offer_sync_id';
    $findCriteria->condition = 'o.sync_id IS NULL';

    $findCommand = Yii::app()->db->schema->commandBuilder->createFindCommand(DaoWarehouse::REMAINDER_TABLE, $findCriteria);
    $garbageOffersSyncIdList = $findCommand->queryColumn();

    if( !empty($garbageOffersSyncIdList) )
    {
      $deleteCriteria = new CDbCriteria();
      SqlHelper::setFastInCondition($deleteCriteria, 'offer_sync_id', $garbageOffersSyncIdList, SqlHelper::STRING_TYPE);

      $deleteCommand = Yii::app()->db->schema->commandBuilder->createDeleteCommand(DaoWarehouse::REMAINDER_TABLE, $deleteCriteria);
      $deleteCommand->execute();
    }
  }

  protected function init()
  {
    $this->daoWarehouse = new DaoWarehouse();
    $this->daoOffer = new DaoOffer();
    $this->daoProduct = new DaoProduct();
  }
}