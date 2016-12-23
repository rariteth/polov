<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.components.ar.*');
Yii::import('frontend.models.order.*');

use argilla\order\domains\Status;

/**
 * Class OrdersDataProvider
 */
class OrdersDataProvider extends CComponent
{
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
    $criteria->compare('status_export', Status::EXPORT_STATUS_PROCESSING);
    $criteria->compare('deleted', 0);

    $orderIterator = new OrderIterator($criteria);
    return $orderIterator;
  }

  public function setStatusProcessing()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('status_export', Status::EXPORT_STATUS_WAITING);
    $criteria->compare('deleted', 0);

    $this->daoOrder->updateOrdersByCriteria(['status_export' => Status::EXPORT_STATUS_PROCESSING], $criteria);
  }

  public function setStatusExported()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('status_export', Status::EXPORT_STATUS_PROCESSING);
    $criteria->compare('deleted', 0);

    $this->daoOrder->updateOrdersByCriteria(['status_export' => Status::EXPORT_STATUS_EXPORTED, 'date_export' => date('Y-m-d H:i:s')], $criteria);
  }
}