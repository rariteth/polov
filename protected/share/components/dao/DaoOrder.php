<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.AbstractDao');
Yii::import('frontend.share.components.ManyRecordInserter');

class DaoOrder extends AbstractDao
{
  const ORDER_TABLE = '{{order}}';

  const ORDER_PRODUCT_TABLE = '{{order_product}}';

  const ORDER_PRODUCT_HISTORY_TABLE = '{{order_product_history}}';

  const ORDER_PRODUCT_ITEM_TABLE = '{{order_product_item}}';

  const ORDER_PRODUCT_DELIVERY_TABLE = '{{order_delivery}}';

  const ORDER_PRODUCT_PAYMENT_TABLE = '{{order_payment}}';

  const ORDER_PRODUCT_DELIVERY_TYPE_TABLE = '{{order_delivery_type}}';

  const ORDER_PRODUCT_DELIVERY_TYPE_ITEM_TABLE = '{{order_delivery_type_item}}';

  const ORDER_PRODUCT_PAYMENT_TYPE_TABLE = '{{order_payment_type}}';

  const ORDER_STATUS_TABLE = '{{order_status}}';

  public function getOrderProductsByAttributes($attributes, $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::ORDER_PRODUCT_TABLE, $criteria, $useCache), $indexBy);
  }

  public function getOrderProductHistoriesByAttributes($attributes, $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::ORDER_PRODUCT_HISTORY_TABLE, $criteria, $useCache), $indexBy);
  }

  public function getOrderDeliveryByAttributes($attributes, $useCache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(self::ORDER_PRODUCT_DELIVERY_TABLE, $criteria, $useCache);
  }

  public function getOrderDeliveriesByAttributes($attributes, $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::ORDER_PRODUCT_DELIVERY_TABLE, $criteria, $useCache), $indexBy);
  }

  public function getOrderPaymentByAttributes($attributes, $useCache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(self::ORDER_PRODUCT_PAYMENT_TABLE, $criteria, $useCache);
  }

  public function getOrderPaymentsByAttributes($attributes, $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::ORDER_PRODUCT_PAYMENT_TABLE, $criteria, $useCache), $indexBy);
  }

  public function getOrderDeliveryTypesByAttributes($attributes, $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::ORDER_PRODUCT_DELIVERY_TYPE_TABLE, $criteria, $useCache), $indexBy);
  }

  public function getOrderDeliveryTypeItemsByAttributes($attributes, $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::ORDER_PRODUCT_DELIVERY_TYPE_ITEM_TABLE, $criteria, $useCache), $indexBy);
  }

  public function getOrderPaymentTypesByAttributes($attributes, $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::ORDER_PRODUCT_PAYMENT_TYPE_TABLE, $criteria, $useCache), $indexBy);
  }

  public function getOrderStatusesByAttributes($attributes, $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::ORDER_STATUS_TABLE, $criteria, $useCache), $indexBy);
  }

  /**
   * @param $data
   *
   * @return mixed
   * @throws CDbException
   */
  public function insertOrderStatus($data)
  {
    return $this->insertData(self::ORDER_STATUS_TABLE, $data);
  }

  public function updateOrdersByCriteria($data, CDbCriteria $criteria)
  {
    $this->updateData(self::ORDER_TABLE, $data, $criteria);
  }

  public function getOrderByAttribute($attributes, $useCache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getOneRecord(self::ORDER_TABLE, $criteria, $useCache);
  }

  public function getOrderListByAttribute($attributes, $useCache = false)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->getAllRecords(self::ORDER_TABLE, $criteria, $useCache);
  }

  /**
   * @param $data
   *
   * @return mixed
   * @throws CDbException
   */
  public function insertOrder($data)
  {
    return $this->insertData(self::ORDER_TABLE, $data);
  }

  public function updateOrder($data, $id)
  {
    $criteria = $this->createCriteriaByAttributes(['id' => $id]);

    $this->updateData(self::ORDER_TABLE, $data, $criteria);
  }

  public function deleteOrderProductsWithRelations($idList)
  {
    $criteria = $this->createCriteriaByAttributes(['id' => $idList]);
    $this->deleteData(self::ORDER_PRODUCT_TABLE, $criteria);

    $criteria = $this->createCriteriaByAttributes(['order_product_id' => $idList]);
    $this->deleteData(self::ORDER_PRODUCT_HISTORY_TABLE, $criteria);

    $criteria = $this->createCriteriaByAttributes(['order_product_id' => $idList]);
    $this->deleteData(self::ORDER_PRODUCT_ITEM_TABLE, $criteria);
  }

  public function insertOrderProduct($data)
  {
    return $this->insertData(self::ORDER_PRODUCT_TABLE, $data);
  }

  public function updateOrderProduct($data, $id)
  {
    $criteria = $this->createCriteriaByAttributes(['id' => $id]);

    return $this->updateData(self::ORDER_PRODUCT_TABLE, $data, $criteria);
  }

  public function deleteOrderProduct($id)
  {
    $criteria = $this->createCriteriaByAttributes(['id' => $id]);

    return $this->deleteData(self::ORDER_PRODUCT_TABLE, $criteria);
  }

  public function insertOrderProductHistory($data)
  {
    return $this->insertData(self::ORDER_PRODUCT_HISTORY_TABLE, $data);
  }

  public function updateOrderProductHistory($data, $id)
  {
    $criteria = $this->createCriteriaByAttributes(['id' => $id]);

    return $this->updateData(self::ORDER_PRODUCT_HISTORY_TABLE, $data, $criteria);
  }

  public function deleteOrderProductHistory($id)
  {
    $criteria = $this->createCriteriaByAttributes(['id' => $id]);

    return $this->deleteData(self::ORDER_PRODUCT_HISTORY_TABLE, $criteria);
  }

  public function insertDelivery($data)
  {
    return $this->insertData(self::ORDER_PRODUCT_DELIVERY_TABLE, $data);
  }

  public function updateDelivery($data, $orderId)
  {
    $criteria = $this->createCriteriaByAttributes(['order_id' => $orderId]);

    $this->updateData(self::ORDER_PRODUCT_DELIVERY_TABLE, $data, $criteria);
  }

  public function insertPayment($data)
  {
    return $this->insertData(self::ORDER_PRODUCT_PAYMENT_TABLE, $data);
  }

  public function getOrderProductItemsByAttributes($attributes, $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return Arr::indexBy($this->getAllRecords(self::ORDER_PRODUCT_ITEM_TABLE, $criteria, $useCache), $indexBy, Arr::ALWAYS_ARRAY_INDEX_TYPE);
  }

  public function insertProductItem($data)
  {
    return $this->insertData(self::ORDER_PRODUCT_ITEM_TABLE, $data);
  }

  /**
   * @return ManyRecordInserter
   */
  public function createProductItemIterator()
  {
    return new ManyRecordInserter(self::ORDER_PRODUCT_ITEM_TABLE);
  }
}