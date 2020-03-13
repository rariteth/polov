<?php
namespace argilla\modules\remainder\components\dumpStatus;

use argilla\modules\remainder\RemainderConfig;
use Yii, CDbCriteria;
use DaoWarehouse, DaoProduct, SqlHelper, Arr;
use ProductDump;
use argilla\core\buffer\Buffer;

Yii::import('frontend.share.helpers.SqlHelper');
Yii::import('frontend.share.helpers.Arr');
Yii::import('frontend.share.components.dao.DaoWarehouse');
Yii::import('frontend.share.components.dao.DaoProduct');
Yii::import('backend.modules.product.models.dump.ProductDump');

class ProductsDumpManager
{
  /**
   * @var DaoWarehouse
   */
  protected $daoWarehouse;

  /**
   * @var DaoProduct
   */
  protected $daoProduct;

  protected $remainderIterator;

  protected $disablesProducts = array();
  protected $availableProduct = array();
  protected $notAvailableProduct = array();

  /**
   * Поле савязи продукта с таблицей остатков (например: offer->sync_id => remainder->offer_sync_id)
   * @var string
   */
  protected $productIdField;

  public function __construct()
  {
    $this->init();
  }

  public function update()
  {
    $this->updateByCriteria(new CDbCriteria());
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

    SqlHelper::setFastInCondition($criteria, $this->productIdField, $data, SqlHelper::STRING_TYPE);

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
    $this->disablesProducts = $this->daoProduct->getProductsByAttributes(['visible' => 0], false, $this->productIdField);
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
    $remainderIterator = new ReminderIterator($criteria, DaoWarehouse::REMAINDER_TABLE, 1000, RemainderConfig::getInstance()->getDbConnection());
    $remainderIterator->primaryKey = null;

    foreach($remainderIterator as $item)
    {
      $this->process($item);
    }
  }

  protected function updateAvailable()
  {
    //$this->updateNoDataProducts();
    $this->updateAvailableProducts();
  }

  protected function updateAvailableProducts()
  {
    if( !empty($this->notAvailableProduct) )
      $this->updateRecords($this->notAvailableProduct, array($this, 'makeUpdateQuery'), array('table' => DaoProduct::PRODUCT_TABLE, 'dumpValue' => ProductDump::NOT_AVAILABLE));

    if( !empty($this->availableProduct) )
      $this->updateRecords($this->availableProduct, array($this, 'makeUpdateQuery'), array('table' => DaoProduct::PRODUCT_TABLE, 'dumpValue' => ProductDump::AVAILABLE));
  }

  /**
   * @param $productIdList
   * @param $available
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
  protected function updateNoDataProducts()
  {
    $allProductIsList = array_unique(array_merge($this->availableProduct, $this->notAvailableProduct));

    $criteria = new CDbCriteria();
    $criteria->addNotInCondition($this->productIdField, $allProductIsList);
    $this->daoProduct->updateProductByCriteria(['dump' => ProductDump::NOT_AVAILABLE], $criteria);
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

  protected function setNotAvailableProduct($productId)
  {
    if( !isset($this->availableProduct[$productId]) )
      $this->notAvailableProduct[$productId] = $productId;
  }

  protected function init()
  {
    $this->daoWarehouse = new DaoWarehouse();
    $this->daoProduct = new DaoProduct();
    $this->productIdField = \argilla\modules\remainder\RemainderConfig::getInstance()->productIdField;
  }
}