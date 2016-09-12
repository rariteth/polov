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
  protected $criteria;

  public function __construct(CDbCriteria $criteria)
  {
    $this->criteria = $criteria;
  }

  /**
   * @return OrderIterator
   */
  public function orderData()
  {
    $orderIterator = new OrderIterator($this->criteria);
    return $orderIterator;
  }
}