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

  public function updateOrdersByCriteria($data, CDbCriteria $criteria)
  {
    $this->updateData(self::ORDER_TABLE, $data, $criteria);
  }
}