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
    $criteria = $this->getMainCriteria();
    $criteria->compare('status_export', Status::EXPORT_STATUS_PROCESSING);

    $orderIterator = new OrderIterator($criteria);
    return $orderIterator;
  }

  public function setStatusProcessing()
  {
    $criteria = $this->getMainCriteria();
    $criteria->compare('status_export', Status::EXPORT_STATUS_WAITING);

    $this->daoOrder->updateOrdersByCriteria(['status_export' => Status::EXPORT_STATUS_PROCESSING], $criteria);
  }

  public function setStatusExported()
  {
    $criteria = $this->getMainCriteria();
    $criteria->compare('status_export', Status::EXPORT_STATUS_PROCESSING);

    $this->daoOrder->updateOrdersByCriteria(['status_export' => Status::EXPORT_STATUS_EXPORTED, 'date_export' => date('Y-m-d H:i:s')], $criteria);
  }

  /**
   * @return CDbCriteria
   */
  private function getMainCriteria()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('deleted', 0);
    $criteria->addCondition('phone != ""');
    $criteria->addNotInCondition('type', [argilla\order\entity\Order::TYPE_REQUEST]);

    return $criteria;
  }
}