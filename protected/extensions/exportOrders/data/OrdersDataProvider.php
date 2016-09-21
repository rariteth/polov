<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.components.ar.*');
Yii::import('frontend.models.order.*');
/**
 * Class OrdersDataProvider
 */
class OrdersDataProvider extends CComponent
{
  const STATUS_WAIT = 'wait';

  const STATUS_EXPORTED = 'exported';

  protected $daoOrder;

  public function __construct()
  {
    $this->daoOrder = new DaoOrder();
  }

  /**
   * @return OrderIterator
   */
  public function orderData()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('status_export', self::STATUS_WAIT);

    $orderIterator = new OrderIterator($criteria);
    return $orderIterator;
  }

  public function setStatusWait()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('status_export', '<>'.self::STATUS_EXPORTED);
    $this->daoOrder->updateOrdersByCriteria(['status_export' => self::STATUS_WAIT], $criteria);
  }

  public function setStatusExported()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('status_export', self::STATUS_WAIT);

    $this->daoOrder->updateOrdersByCriteria(['status_export' => self::STATUS_EXPORTED, 'date_export' => date('Y-m-d H:i:s')], $criteria);
  }
}