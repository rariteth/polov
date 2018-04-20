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
    //$this->updateNoDataProducts();
    $this->updateAvailableProducts();
  }

  protected function updateAvailableProducts()
  {
    if( !empty($this->notAvailableProduct) )
      $this->updateRecords($this->notAvailableProduct, array($this, 'makeUpdateQuery'), array('table' => DaoProduct::PRODUCT_TABLE, 'dumpValue' => 2));

    if( !empty($this->availableProduct) )
      $this->updateRecords($this->availableProduct, array($this, 'makeUpdateQuery'), array('table' => DaoProduct::PRODUCT_TABLE, 'dumpValue' => 1));
  }

  protected function updateAvailableProductsByIdList($productIdList, $available)
  {
    $criteria = new CDbCriteria();
    SqlHelper::setFastInCondition($criteria, 'id', $productIdList, SqlHelper::INT_TYPE);
    Yii::app()->db->commandBuilder->createUpdateCommand(DaoProduct::PRODUCT_TABLE, array('dump' => $available), $criteria)->execute();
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

  protected function setNotAvailableProduct($productId)
  {
    if( !isset($this->availableProduct[$productId]) )
      $this->notAvailableProduct[$productId] = $productId;
  }

  protected function init()
  {
    $this->daoWarehouse = new DaoWarehouse();
    $this->daoProduct = new DaoProduct();
  }
}