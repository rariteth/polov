<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.behaviors.dao.*');
Yii::import('frontend.share.helpers.*');

Yii::import('frontend.extensions.argillaImport.components.base.buffer.*');

class DumpStatusManager
{
  protected $daoWarehouse;

  protected $remainderIterator;

  protected $availableOffers = array();
  protected $availableProduct = array();
  protected $notAvailableOffers = array();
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

  protected function updateByCriteria(CDbCriteria $criteria)
  {
    $this->setRemaindersData($criteria);

    //to-do: Нельзя так делать для товаров у которых есть предложения
    Yii::app()->db->commandBuilder->createUpdateCommand(DaoProductBehavior::PRODUCT_TABLE, array('dump' => 0), new CDbCriteria())->execute();

    if( !empty($this->availableProduct) )
      $this->updateRecords($this->availableProduct, array($this, 'makeUpdateQuery'), array('table' => DaoProductBehavior::PRODUCT_TABLE, 'dumpValue' => 1));

    if( !empty($this->notAvailableProduct) )
      $this->updateRecords($this->notAvailableProduct, array($this, 'makeUpdateQuery'), array('table' => DaoProductBehavior::PRODUCT_TABLE, 'dumpValue' => 0));

    if( !empty($this->availableProduct) )
      $this->updateRecords($this->availableOffers, array($this, 'makeUpdateQuery'), array('table' => DaoOfferBehavior::OFFER_TABLE, 'dumpValue' => 1));

    if( !empty($this->notAvailableProduct) )
      $this->updateRecords($this->notAvailableOffers, array($this, 'makeUpdateQuery'), array('table' => DaoOfferBehavior::OFFER_TABLE, 'dumpValue' => 0));
  }

  public function makeUpdateQuery($data, $table, $dumpValue)
  {
    if( empty($data) )
      return;

    $criteria = new CDbCriteria();

    SqlHelper::setFastInCondition($criteria, 'sync_id', $data, SqlHelper::STRING_TYPE);

    Yii::app()->db->schema->commandBuilder->createUpdateCommand($table, array('dump' => $dumpValue), $criteria)->execute();
  }

  protected function process($item)
  {
    $offerId = Arr::get($item, 'offer_sync_id');
    $productId = Arr::get($item, 'product_sync_id');

    if( $item['amount'] > 0 )
    {
      $this->availableOffers[$offerId] = $offerId;
      $this->availableProduct[$productId] = $productId;

      unset($this->notAvailableOffers[$offerId], $this->notAvailableProduct[$productId]);
    }
    else
    {
      if( !isset($this->availableOffers[$offerId]) )
        $this->notAvailableOffers[$offerId] = $offerId;

      if( !isset($this->availableProduct[$productId]) )
        $this->notAvailableProduct[$productId] = $productId;
    }
  }

  protected function updateRecords($idList, $callback, $callbackParams = array(),  $bufferSize = 500)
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
    $remainderIterator = new ReminderIterator($criteria, DaoWarehousesBehaviors::REMAINDER_TABLE, 1000);
    $remainderIterator->primaryKey = null;

    foreach($remainderIterator as $item)
    {
      $this->process($item);
    }
  }

  protected function init()
  {
    $this->daoWarehouse = new DaoWarehousesBehaviors();
    $this->daoWarehouse->init();
  }
}