<?php
namespace argilla\modules\remainder\components\dumpStatus;

use argilla\modules\remainder\RemainderConfig;
use Yii, CDbCriteria, CHtml;
use DaoWarehouse, DaoProduct, DaoOffer, SqlHelper, Arr;
use ProductDump;
use argilla\core\buffer\Buffer;

Yii::import('frontend.share.helpers.SqlHelper');
Yii::import('frontend.share.helpers.Arr');
Yii::import('frontend.share.components.dao.DaoWarehouse');
Yii::import('frontend.share.components.dao.DaoProduct');
Yii::import('frontend.share.components.dao.DaoOffer');
Yii::import('backend.modules.product.models.dump.ProductDump');
Yii::import('share.components.CurrentTransaction');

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

  /**
   * Поле савязи продукта с таблицей остатков (например: offer->sync_id => remainder->offer_sync_id)
   * @var string
   */
  protected $productIdField;

  /**
   * Поле савязи торгового предложения с таблицей остатков (например: offer->sync_id => remainder->offer_sync_id)
   * @var string
   */
  protected $offerIdField;

  protected $transaction;

  public function __construct()
  {
    $this->init();
  }

  /**
   * @throws \CDbException
   */
  public function update()
  {
    $this->transaction = new \CurrentTransaction();
    try
    {
      $this->updateByCriteria(new CDbCriteria());
      $this->transaction->commitTransaction();
    }
    catch(\Exception $exception)
    {
      $this->transaction->rollbackTransaction();
    }
  }

  /**
   * @param $data
   * @param $table
   * @param $dumpValue
   *
   * @throws \CDbException
   */
  public function makeUpdateQuery($data, $table, $dumpValue)
  {
    if( empty($data) )
      return;

    $criteria = new CDbCriteria();

    if( $table == DaoOffer::OFFER_TABLE)
      $fieldId = $this->offerIdField;
    else
      $fieldId = $this->productIdField;

    SqlHelper::setFastInCondition($criteria, $fieldId, $data, SqlHelper::STRING_TYPE);

    Yii::app()->db->schema->commandBuilder->createUpdateCommand($table, array('dump' => $dumpValue), $criteria)->execute();
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @throws \CDbException
   */
  protected function updateByCriteria(CDbCriteria $criteria)
  {
    //$this->clearGarbage();
    $this->setDisabledOffers();
    $this->setRemaindersData($criteria);
    $this->updateAvailable();
  }

  protected function setDisabledOffers()
  {
    $this->disablesOffers = $this->daoOffer->getOffersByAttributes(['visible' => 0], false, $this->offerIdField);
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
    $remainderIterator = new ReminderIterator($criteria, DaoWarehouse::REMAINDER_TABLE, 1000, RemainderConfig::getInstance()->getDbConnection());
    $remainderIterator->primaryKey = null;

    foreach($remainderIterator as $item)
    {
      $this->process($item);
    }
  }

  /**
   * @throws \CDbException
   */
  protected function updateAvailable()
  {
    $this->updateNoDataOffers();
    $this->updateNoDataProducts();

    $this->updateAvailableProducts();

    if( !empty($this->availableOffers) )
      $this->updateRecords($this->availableOffers, array($this, 'makeUpdateQuery'), array('table' => DaoOffer::OFFER_TABLE, 'dumpValue' => ProductDump::AVAILABLE));

    if( !empty($this->notAvailableOffers) )
      $this->updateRecords($this->notAvailableOffers, array($this, 'makeUpdateQuery'), array('table' => DaoOffer::OFFER_TABLE, 'dumpValue' => ProductDump::NOT_AVAILABLE));
  }

  /**
   * @throws \CDbException
   */
  protected function updateAvailableProducts()
  {
    if( !empty($this->notAvailableProduct) )
      $this->updateRecords($this->notAvailableProduct, array($this, 'makeUpdateQuery'), array('table' => DaoProduct::PRODUCT_TABLE, 'dumpValue' => ProductDump::NOT_AVAILABLE));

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
      $this->updateRecords($this->availableProduct, array($this, 'makeUpdateQuery'), array('table' => DaoProduct::PRODUCT_TABLE, 'dumpValue' => ProductDump::AVAILABLE));
  }

  protected function getProductIdListByOffersSyncId()
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'product_id, '.$this->offerIdField;
    $criteria->distinct = true;
    SqlHelper::setFastInCondition($criteria, $this->offerIdField, $this->offersWithEmptyProducts, SqlHelper::STRING_TYPE);
    $command = Yii::app()->db->schema->commandBuilder->createFindCommand(DaoOffer::OFFER_TABLE, $criteria);

    return CHtml::listData($command->queryAll(), $this->offerIdField, 'product_id');
  }

  /**
   * @param $productIdList
   * @param $available
   *
   * @throws \CDbException
   */
  protected function updateAvailableProductsByIdList($productIdList, $available)
  {
    $criteria = new CDbCriteria();
    SqlHelper::setFastInCondition($criteria, 'id', $productIdList, SqlHelper::INT_TYPE);
    Yii::app()->db->commandBuilder->createUpdateCommand(DaoProduct::PRODUCT_TABLE, array('dump' => $available), $criteria)->execute();
  }

  /**
   * @throws \CDbException
   */
  protected function updateNoDataOffers()
  {
    $allOfferIsList = array_unique(array_merge($this->availableOffers, $this->notAvailableOffers));

    $criteria = new CDbCriteria();
    $criteria->addNotInCondition($this->offerIdField, $allOfferIsList);
    $this->daoOffer->updateOfferByCriteria(['dump' => ProductDump::NOT_AVAILABLE], $criteria);
  }

  /**
   * @throws \CDbException
   */
  protected function updateNoDataProducts()
  {
    $allProductIsList = array_unique(array_merge($this->availableProduct, $this->notAvailableProduct));

    $criteria = new CDbCriteria();
    $criteria->addNotInCondition($this->productIdField, $allProductIsList);
    $this->daoProduct->updateProductByCriteria(['dump' => ProductDump::NOT_AVAILABLE], $criteria);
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
    $findCriteria->join = 'LEFT OUTER JOIN '.DaoOffer::OFFER_TABLE.' AS o ON o.'.$this->offerIdField.' = t.offer_sync_id';
    $findCriteria->condition = 'o.'.$this->offerIdField.' IS NULL';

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
    $this->offerIdField = \argilla\modules\remainder\RemainderConfig::getInstance()->offerIdField;
    $this->productIdField = \argilla\modules\remainder\RemainderConfig::getInstance()->productIdField;
    $this->transaction = new \CurrentTransaction();
  }
}