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
class ProductsDumpManager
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

  protected $disablesProducts = array();
  protected $availableProduct = array();
  protected $notAvailableProduct = array();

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
    $this->setDisabledProducts();
    $this->setRemaindersData($criteria);
    $this->updateAvailable();
  }

  protected function setDisabledProducts()
  {
    $this->disablesProducts = $this->daoProduct->getProductsByAttributes(['visible' => 0], false, 'sync_id');
  }

  protected function process($item)
  {
    $productId = Arr::get($item, 'product_sync_id');

    if( $item['amount'] > 0 && !$this->isDisabledProduct($productId) )
    {
      $this->setAvailableProduct($productId);
    }
    else
    {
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
    $this->updateAvailableProducts();
  }

  protected function updateAvailableProducts()
  {
    if( !empty($this->notAvailableProduct) )
      $this->updateRecords($this->notAvailableProduct, array($this, 'makeUpdateQuery'), array('table' => DaoProduct::PRODUCT_TABLE, 'dumpValue' => 0));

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

  protected function isDisabledProduct($productId)
  {
    return isset($this->disablesProducts[$productId]);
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