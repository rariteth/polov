<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class DaoOrder extends AbstractDao
{
  const ORDER_TABLE = '{{order}}';

  const ORDER_PRODUCT_TABLE = '{{order_product}}';

  const ORDER_PRODUCT_HISTORY_TABLE = '{{order_product_history}}';

  const ORDER_PRODUCT_DELIVERY_TABLE = '{{order_delivery}}';

  const ORDER_PRODUCT_PAYMENT_TABLE = '{{order_payment}}';

  const ORDER_PRODUCT_DELIVERY_TYPE_TABLE = '{{order_delivery_type}}';

  const ORDER_PRODUCT_PAYMENT_TYPE_TABLE = '{{order_payment_type}}';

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

  public function getOrderDeliveriesByAttributes($attributes, $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::ORDER_PRODUCT_DELIVERY_TABLE, $criteria, $useCache), $indexBy);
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

  public function getOrderPaymentTypesByAttributes($attributes, $useCache = false, $indexBy = null)
  {
    $criteria = $this->createCriteriaByAttributes($attributes);

    return $this->indexData($this->getAllRecords(self::ORDER_PRODUCT_PAYMENT_TYPE_TABLE, $criteria, $useCache), $indexBy);
  }

  public function updateOrdersByCriteria($data, CDbCriteria $criteria)
  {
    $this->updateData(self::ORDER_TABLE, $data, $criteria);
  }
}